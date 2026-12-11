"use strict";

(() => {
    const list = document.querySelector("#worktime-index .result-list");
    if (!list) {
        return;
    }

    const header = document.getElementById("header");
    const title = document.getElementById("page-title-block");
    const updateOffset = () => {
        const pinned = title.classList.contains("sticky") ? title : header;
        const top = Number.parseFloat(getComputedStyle(pinned).top);
        list.style.setProperty("--worktime-header-offset", top + pinned.offsetHeight + "px");
    };

    const resize = new ResizeObserver(updateOffset);
    resize.observe(header);
    resize.observe(title);
    new MutationObserver(updateOffset).observe(title, {
        attributes: true,
        attributeFilter: ["class"],
    });
    updateOffset();
})();
