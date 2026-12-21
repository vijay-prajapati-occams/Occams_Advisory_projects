const cardColors = [
    "#FFE8DC",
    "#CFFFEB",
    "#BDECFF",
    "#FFE8DC",
];

function renderCards(containerId, dataArray) {
    const container = document.getElementById(containerId);
    const isCompactView = window.innerWidth < 992;
    container.innerHTML = "";

    dataArray.forEach((item, index) => {
        const col = document.createElement("div");
        col.classList.add("col-12", "col-lg-auto", "p-md-0");

        const card = document.createElement("div");
        card.classList.add("card-wrapper");
        card.style.background = cardColors[index % cardColors.length];

        const img = document.createElement("img");
        img.src = item.image;
        img.alt = item.title;
        if (isCompactView) {
            img.style.width = "50px";
            img.style.height = "50px";
        } else {
            img.style.width = "50px";
            img.style.height = "50px";
        }
        img.classList.add("card-icon");

        const title = document.createElement("h6");
        title.innerText = item.title;
        title.classList.add("fw-bold", "m-0");

        const content = document.createElement("div");
        content.classList.add("card-content", "d-flex", "w-100");
        content.style.transition = "transform 0.9s ease-in-out";
        content.appendChild(title);

        if (isCompactView) {
            const wrapper = document.createElement("div");
            wrapper.classList.add("d-flex", "align-items-center", "gap-2", "small-screen-wrapper");
            wrapper.appendChild(img);
            wrapper.appendChild(content);
            card.appendChild(wrapper);
        } else {
            img.style.position = "absolute";
            img.style.top = "10%";
            card.appendChild(img);
            card.appendChild(content);
        }

        const desc = document.createElement("div");
        desc.classList.add("card-description");
        desc.innerHTML = `<p class="m-0 line-clamp-6">${item.description}</p>`;

        if (index === 0) {
            card.classList.add("expandable");
            content.classList.add("expandable");
            card.appendChild(desc);
        } else {
            card.classList.add("expanded");
            content.classList.add("expanded");
        }

        let hoverTimer;

        card.addEventListener("mouseenter", () => {
            clearTimeout(hoverTimer);

            hoverTimer = setTimeout(() => {
                document.querySelectorAll(`#${containerId} .card-wrapper`).forEach(c => {
                    c.classList.remove("expandable");
                    c.classList.add("expanded");

                    const inner = c.querySelector(".card-content");
                    inner.classList.remove("expandable");
                    inner.classList.add("expanded");

                    const d = c.querySelector(".card-description");
                    if (d) d.remove();
                });

                card.classList.remove("expanded");
                card.classList.add("expandable");
                content.classList.remove("expanded");
                content.classList.add("expandable");

                if (!card.contains(desc)) card.appendChild(desc);
            }, 300);
        });

        card.addEventListener("mouseleave", () => {
            clearTimeout(hoverTimer);
        });

        col.appendChild(card);
        container.appendChild(col);
    });
}

let resizeTimer;
window.addEventListener("resize", () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        renderCards("emotional", emotional);
    }, 200);
});
