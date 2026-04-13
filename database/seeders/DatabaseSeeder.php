<?php

namespace Database\Seeders;

use App\Enums\AssetStatus;
use App\Enums\KnowledgeArticleStatus;
use App\Enums\SectorRole;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Asset;
use App\Models\KnowledgeArticle;
use App\Models\Sector;
use App\Models\SoftwareLicense;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::query()->create([
            'name' => 'Super Admin',
            'email' => 'dev@admin.com.br',
            'job_title' => 'Administrador global',
            'is_super_admin' => true,
            'password' => Hash::make('password'),
        ]);

        $tech = User::query()->create([
            'name' => 'Ana Técnica',
            'email' => 'ana@empresa.local',
            'job_title' => 'Analista de suporte',
            'password' => Hash::make('password'),
        ]);

        $manager = User::query()->create([
            'name' => 'Carlos Gestor',
            'email' => 'carlos@empresa.local',
            'job_title' => 'Coordenador de TI',
            'password' => Hash::make('password'),
        ]);

        $requester = User::query()->create([
            'name' => 'Bianca Usuária',
            'email' => 'bianca@empresa.local',
            'job_title' => 'Analista financeira',
            'password' => Hash::make('password'),
        ]);

        $ti = Sector::query()->create([
            'name' => 'Tecnologia da Informação',
            'slug' => 'ti',
            'description' => 'Suporte interno, patrimônio e licenciamento de TI.',
            'accent_color' => '#2563eb',
        ]);

        $rh = Sector::query()->create([
            'name' => 'Recursos Humanos',
            'slug' => 'rh',
            'description' => 'Atendimentos internos de RH.',
            'accent_color' => '#0ea5e9',
        ]);

        $ti->memberships()->createMany([
            ['user_id' => $manager->id, 'role' => SectorRole::ADMIN],
            ['user_id' => $tech->id, 'role' => SectorRole::TECHNICIAN],
            ['user_id' => $requester->id, 'role' => SectorRole::USER],
        ]);

        $rh->memberships()->createMany([
            ['user_id' => $requester->id, 'role' => SectorRole::USER],
        ]);

        foreach (Sector::query()->get() as $sector) {
            foreach (TicketPriority::cases() as $priority) {
                $sector->slas()->create([
                    'priority' => $priority,
                    'first_response_minutes' => match ($priority) {
                        TicketPriority::LOW => 240,
                        TicketPriority::MEDIUM => 120,
                        TicketPriority::HIGH => 60,
                        TicketPriority::URGENT => 15,
                    },
                    'resolution_minutes' => match ($priority) {
                        TicketPriority::LOW => 4320,
                        TicketPriority::MEDIUM => 1440,
                        TicketPriority::HIGH => 480,
                        TicketPriority::URGENT => 120,
                    },
                ]);
            }
        }

        $infra = $ti->ticketCategories()->create([
            'name' => 'Infraestrutura',
            'description' => 'Incidentes de rede, máquina e acessos.',
            'color' => '#2563eb',
        ]);

        $sistemas = $ti->ticketCategories()->create([
            'name' => 'Sistemas',
            'description' => 'Aplicações, ERP e integrações.',
            'color' => '#0ea5e9',
        ]);

        $baseCategoria = $ti->knowledgeCategories()->create([
            'name' => 'Acessos e senhas',
            'description' => 'Passo a passo de login, VPN e MFA.',
        ]);

        KnowledgeArticle::query()->create([
            'sector_id' => $ti->id,
            'knowledge_category_id' => $baseCategoria->id,
            'author_id' => $manager->id,
            'title' => 'Como redefinir a senha do Windows',
            'slug' => 'como-redefinir-senha-windows',
            'excerpt' => 'Fluxo rápido para redefinição com MFA.',
            'body' => 'Acesse o portal interno, clique em "Esqueci minha senha" e conclua a validação multifator.',
            'status' => KnowledgeArticleStatus::PUBLISHED,
            'is_featured' => true,
            'published_at' => now(),
        ]);

        $assetCategory = $ti->assetCategories()->create([
            'name' => 'Notebook',
            'description' => 'Equipamentos móveis corporativos.',
        ]);

        Asset::query()->create([
            'sector_id' => $ti->id,
            'asset_category_id' => $assetCategory->id,
            'responsible_user_id' => $requester->id,
            'name' => 'Notebook Dell Latitude',
            'brand' => 'Dell',
            'model' => 'Latitude 7440',
            'serial_number' => 'SN-DEMO-001',
            'patrimony_number' => 'PAT-2026-001',
            'status' => AssetStatus::IN_USE,
            'delivered_at' => now()->subMonths(3),
            'notes' => 'Equipamento entregue com dock station.',
            'qr_code_value' => 'ti|PAT-2026-001|demo',
        ]);

        SoftwareLicense::query()->create([
            'sector_id' => $ti->id,
            'product_name' => 'Microsoft 365 E3',
            'vendor' => 'Microsoft',
            'seats_total' => 40,
            'status' => 'active',
            'expires_at' => now()->addYear(),
            'notes' => 'Contrato anual corporativo.',
        ]);

        $ticket = Ticket::query()->create([
            'sector_id' => $ti->id,
            'ticket_category_id' => $infra->id,
            'requester_id' => $requester->id,
            'assigned_to_id' => $tech->id,
            'code' => 'TI-260413-0001',
            'title' => 'VPN não conecta fora do escritório',
            'description' => 'Erro ao autenticar quando tento acessar a rede interna.',
            'priority' => TicketPriority::HIGH,
            'status' => TicketStatus::IN_PROGRESS,
            'first_response_due_at' => now()->addHour(),
            'resolution_due_at' => now()->addHours(8),
            'first_response_at' => now()->subMinutes(15),
            'last_message_at' => now()->subMinutes(10),
        ]);

        $ticket->messages()->createMany([
            [
                'user_id' => $requester->id,
                'body' => 'Ao tentar autenticar na VPN aparece erro de certificado.',
                'is_internal' => false,
                'is_system' => false,
            ],
            [
                'user_id' => $tech->id,
                'body' => 'Estou validando o certificado local e atualizando o cliente.',
                'is_internal' => false,
                'is_system' => false,
            ],
        ]);

        Ticket::query()->create([
            'sector_id' => $ti->id,
            'ticket_category_id' => $sistemas->id,
            'requester_id' => $requester->id,
            'code' => 'TI-260413-0002',
            'title' => 'Liberação de acesso ao SAP',
            'description' => 'Necessário perfil fiscal para fechamento mensal.',
            'priority' => TicketPriority::MEDIUM,
            'status' => TicketStatus::OPEN,
            'first_response_due_at' => now()->addHours(2),
            'resolution_due_at' => now()->addDay(),
            'last_message_at' => now(),
        ]);
    }
}
