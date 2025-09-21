if (typeof document && typeof document !== "undefined") {
    document.addEventListener("DOMContentLoaded", function () {
        let timer;
        const input = document.getElementById("searchInput");
        const form = document.getElementById("searchForm");
        input.addEventListener("input", function () {
            clearTimeout(timer);
            timer = setTimeout(() => {
                form.submit();
            }, 400); // debounce 400ms
        });
    });
}
