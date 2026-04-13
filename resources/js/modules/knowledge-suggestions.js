const suggestionWrappers = document.querySelectorAll('[data-knowledge-suggestions]');

const debounce = (callback, delay = 400) => {
    let timer;

    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => callback(...args), delay);
    };
};

suggestionWrappers.forEach((wrapper) => {
    const endpoint = wrapper.dataset.endpoint;
    const titleInput = document.querySelector(wrapper.dataset.titleTarget);
    const bodyInput = document.querySelector(wrapper.dataset.bodyTarget);

    if (!endpoint || !titleInput || !bodyInput) {
        return;
    }

    const fetchSuggestions = debounce(async () => {
        const query = `${titleInput.value} ${bodyInput.value}`.trim();

        if (query.length < 5) {
            wrapper.innerHTML = '<p class="text-sm text-slate-400">Digite mais detalhes para receber sugestões automáticas.</p>';
            return;
        }

        const response = await window.axios.get(endpoint, {
            params: {
                query,
            },
        });

        const articles = response.data.data ?? [];

        if (!articles.length) {
            wrapper.innerHTML = '<p class="text-sm text-slate-400">Nenhum artigo relacionado encontrado ainda.</p>';
            return;
        }

        wrapper.innerHTML = articles
            .map((article) => `
                <a href="${article.url}" class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3 transition hover:bg-white/10">
                    <p class="text-sm font-semibold text-white">${article.title}</p>
                    <p class="mt-1 text-xs text-slate-400">${article.excerpt}</p>
                </a>
            `)
            .join('');
    });

    titleInput.addEventListener('input', fetchSuggestions);
    bodyInput.addEventListener('input', fetchSuggestions);
});
