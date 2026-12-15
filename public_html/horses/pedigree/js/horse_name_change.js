
(function () {

    const input =
        document.getElementById(
            'horseSearch'
        );

    const results =
        document.getElementById(
            'searchResults'
        );

    if (!input || !results) {
        return;
    }

    let timer = null;
    let controller = null;


    const englishNameInput = document.getElementById('newEnglishName');
    const englishNameCount = document.getElementById('englishNameCount');
    const englishNameWarning = document.getElementById('englishNameWarning');

    function updateEnglishNameWarning() {
        if (!englishNameInput || !englishNameCount || !englishNameWarning) return;
        const length = englishNameInput.value.length;
        englishNameCount.textContent = String(length);
        englishNameWarning.style.display = length >= 17 ? 'inline' : 'none';
    }

    if (englishNameInput) {
        englishNameInput.addEventListener('input', updateEnglishNameWarning);
        updateEnglishNameWarning();
    }



    function hideResults() {

        results.classList.remove(
            'show'
        );

        results.innerHTML = '';
    }


    function escapeHtml(value) {

        const div =
            document.createElement(
                'div'
            );

        div.textContent =
            String(
                value ?? ''
            );

        return div.innerHTML;
    }


    function renderItems(items) {

        if (!items.length) {
            results.innerHTML =
                '<div class="search-state">لا يوجد خيل مطابق لرقم الوشم أو رقم العينة.</div>';
            results.classList.add('show');
            return;
        }

        results.innerHTML = items.map(item => `
            <button type="button" class="result-item" data-id="${Number(item.id)}">
                <span class="result-main">
                    <span class="result-name">${escapeHtml(item.arabic_name || '—')}</span>
                    <span class="result-meta">
                        <span class="result-code">الوشم: ${escapeHtml(item.tattoo_number || '—')}</span>
                        <span class="result-code">العينة: ${escapeHtml(item.sample_number || '—')}</span>
                    </span>
                </span>
                <span class="result-side">
                    <span class="result-en">${escapeHtml(item.english_name || '—')}</span>
                    <span class="result-gov">${escapeHtml(item.governorate_name || '—')}</span>
                </span>
            </button>
        `).join('');

        results.classList.add('show');

        results.querySelectorAll('.result-item').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.dataset.id;
                if (!id) return;

                const params = new URLSearchParams(window.location.search);
                params.delete('ajax');
                params.delete('q');
                params.set('horse_id', id);

                window.location.href =
                    window.location.pathname + '?' + params.toString();
            });
        });
    }

    async function search() {

        const q =
            input.value.trim();

        if (q === '') {
            hideResults();
            return;
        }

        if (controller) {
            controller.abort();
        }

        controller =
            new AbortController();

        try {

            const response =
                await fetch(
                    window.location.pathname
                    + '?ajax=search&q='
                    + encodeURIComponent(q),
                    {
                        signal:
                            controller.signal,

                        credentials:
                            'same-origin'
                    }
                );

            if (!response.ok) {
                throw new Error(
                    'HTTP '
                    + response.status
                );
            }

            const raw = await response.text();
            let data = null;

            try {
                data = JSON.parse(raw);
            } catch (_) {
                throw new Error('استجابة البحث غير صحيحة من الخادم.');
            }

            if (!data || data.success !== true) {
                throw new Error(data?.message || 'تعذر تنفيذ البحث.');
            }

            renderItems(Array.isArray(data.items) ? data.items : []);

        } catch (error) {

            if (
                error.name
                === 'AbortError'
            ) {
                return;
            }

            results.innerHTML =
                '<div class="search-state error">'
                + escapeHtml(error.message || 'تعذر تنفيذ البحث.')
                + '</div>';

            results.classList.add(
                'show'
            );
        }
    }


    input.addEventListener(
        'input',
        function () {

            clearTimeout(
                timer
            );

            timer =
                setTimeout(
                    search,
                    220
                );
        }
    );


    document.addEventListener(
        'click',
        function (event) {

            if (
                !results.contains(
                    event.target
                )
                &&
                event.target !== input
            ) {
                hideResults();
            }
        }
    );

})();
