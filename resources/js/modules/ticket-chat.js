const ticketContainers = document.querySelectorAll('[data-ticket-stream]');

const escapeHtml = (value = '') => {
    return String(value)
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
};

const renderAttachment = (attachment) => `
    <a href="${attachment.url}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs text-blue-200 transition hover:bg-white/10">
        <span>${escapeHtml(attachment.original_name)}</span>
        <span class="text-slate-400">${escapeHtml(attachment.human_size)}</span>
    </a>
`;

const renderMessage = (message, currentUserId) => {
    const isOwn = Number(currentUserId) === Number(message.user.id);
    const bubbleClasses = isOwn
        ? 'ml-auto bg-blue-500/20 border-blue-400/30'
        : 'mr-auto bg-white/5 border-white/10';
    const body = message.body ? escapeHtml(message.body) : '';

    const attachments = message.attachments.length
        ? `<div class="mt-3 flex flex-wrap gap-2">${message.attachments.map(renderAttachment).join('')}</div>`
        : '';

    return `
        <article data-message-id="${message.id}" class="max-w-3xl rounded-3xl border ${bubbleClasses} px-4 py-3">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold text-white">${escapeHtml(message.user.name)}</p>
                    <p class="text-xs text-slate-400">${escapeHtml(message.user.role_label ?? '')}</p>
                </div>
                <time class="text-xs text-slate-500">${escapeHtml(message.sent_at)}</time>
            </div>
            <div class="mt-3 whitespace-pre-line text-sm leading-6 text-slate-200">${body}</div>
            ${attachments}
        </article>
    `;
};

ticketContainers.forEach((container) => {
    if (!window.Echo) {
        return;
    }

    const ticketId = container.dataset.ticketId;
    const currentUserId = container.dataset.currentUserId;

    window.Echo.private(`ticket.${ticketId}`)
        .listen('.ticket.message.created', (event) => {
            if (container.querySelector(`[data-message-id="${event.message.id}"]`)) {
                return;
            }

            container.insertAdjacentHTML('beforeend', renderMessage(event.message, currentUserId));
            container.scrollTop = container.scrollHeight;
        })
        .listen('.ticket.status.changed', (event) => {
            const statusNode = document.querySelector('[data-ticket-status]');

            if (statusNode) {
                statusNode.textContent = event.status.label;
                statusNode.dataset.status = event.status.value;
            }
        });
});
