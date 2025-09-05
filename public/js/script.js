// js/script.js
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.querySelector(".sidebar");
    const sidebarToggle = document.querySelector("#sidebarToggle");
    const sidebarToggleTop = document.querySelector("#sidebarToggleTop");

    // Recolher/expandir sidebar
    if (sidebarToggle) {
        sidebarToggle.addEventListener("click", function () {
            sidebar.classList.toggle("toggled");
        });
    }

    if (sidebarToggleTop) {
        sidebarToggleTop.addEventListener("click", function () {
            sidebar.classList.toggle("toggled");
        });
    }

    // Scroll to top button
    const scrollBtn = document.querySelector(".scroll-to-top");

    // Mostrar/ocultar botão de scroll para o topo
    window.addEventListener("scroll", function () {
        if (window.scrollY > 100) {
            scrollBtn.style.display = "block";
        } else {
            scrollBtn.style.display = "none";
        }
    });

    // ========== DROPDOWN DO USUÁRIO ==========
    const userDropdownToggle = document.getElementById("userDropdown");
    const userDropdownMenu = document.querySelector(".dropdown-menu");

    if (userDropdownToggle && userDropdownMenu) {
        userDropdownToggle.addEventListener("click", function (e) {
            e.preventDefault();
            userDropdownMenu.classList.toggle("show");
        });

        // Fecha o dropdown ao clicar fora
        document.addEventListener("click", function (e) {
            if (!userDropdownToggle.contains(e.target) && !userDropdownMenu.contains(e.target)) {
                userDropdownMenu.classList.remove("show");
            }
        });
    }

    // ========== COLLAPSE MENU DO SIDEBAR COM SUPORTE A FLOATING ==========
    document.querySelectorAll('[data-toggle="collapse"]').forEach(function (toggle) {
        const targetSelector = toggle.getAttribute("data-target");
        const target = document.querySelector(targetSelector);
        const sidebar = document.querySelector(".sidebar");

        toggle.classList.add("collapsed");

        toggle.addEventListener("click", function (e) {
            e.preventDefault();

            // Fecha todos os outros colapsáveis
            document.querySelectorAll(".sidebar .collapse").forEach(c => {
                if (c !== target) {
                    c.classList.remove("show");
                    const trigger = document.querySelector(`[data-target="#${c.id}"]`);
                    if (trigger) trigger.classList.add("collapsed");
                }
            });

            // Toggle menu clicado
            target.classList.toggle("show");
            toggle.classList.toggle("collapsed");

            const sidebarWidth = 70; // largura da sidebar recolhida
            const gap = 20; // distância desejada entre sidebar e menu

            // Se sidebar estiver recolhida, reposiciona o menu como flutuante
            if (sidebar.classList.contains("toggled")) {
                const toggleRect = toggle.getBoundingClientRect();

                // Aplica posicionamento fora da sidebar
                target.style.position = "fixed";
                target.style.left = `${sidebarWidth + gap}px`;
                //target.style.left = "100px";
                target.style.top = `${toggleRect.top}px`;
                target.style.zIndex = "1050";
                target.style.minWidth = "180px";
                target.style.padding = "0.5rem 0";
            } else {
                // Resetar estilo flutuante se estiver expandida
                target.style.position = "";
                target.style.left = "";
                target.style.top = "";
                target.style.zIndex = "";
                target.style.minWidth = "";
                target.style.padding = "";
            }
        });
    });

    // Fecha o menu flutuante se clicar fora
    document.addEventListener("click", function (e) {
        const sidebar = document.querySelector(".sidebar");
        const isToggle = e.target.closest('[data-toggle="collapse"]');
        const isCollapse = e.target.closest('.sidebar .collapse');

        if (!isToggle && !isCollapse && sidebar.classList.contains("toggled")) {
            document.querySelectorAll(".sidebar .collapse").forEach(c => c.classList.remove("show"));
        }
    });

});
