document.addEventListener('DOMContentLoaded', function () {
            const tabs = document.querySelectorAll('.js-tab-nav a');
            const contents = document.querySelectorAll('.js-tab-content');

            // Восстановление активной вкладки из localStorage или установка по умолчанию
            const activeTab = localStorage.getItem('ccc_active_tab') || 'general';

            function activateTab(tabName) {
                tabs.forEach(t => {
                    const isActive = t.getAttribute('data-tab') === tabName;
                    t.classList.toggle('nav-tab-active', isActive);
                });

                contents.forEach(c => {
                    c.style.display = c.getAttribute('data-tab') === tabName ? 'block' : 'none';
                });
            }

            activateTab(activeTab); // Показ нужной вкладки

            tabs.forEach(tab => {
                tab.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = this.getAttribute('data-tab');
                    localStorage.setItem('ccc_active_tab', target);
                    activateTab(target);
                });
            });
        });
