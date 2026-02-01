const locationInput = document.getElementById("location");
const minPriceInput = document.getElementById("min_price");
const maxPriceInput = document.getElementById("max_price");
const typeInput = document.getElementById("type");
const resultBox = document.getElementById("results");
const table = document.querySelector("table");

// Trigger search
[locationInput, minPriceInput, maxPriceInput].forEach(el =>
    el.addEventListener("input", fetchResults)
);
typeInput.addEventListener("change", fetchResults);

function fetchResults() {
    const location = locationInput.value.trim();
    const min = minPriceInput.value;
    const max = maxPriceInput.value;
    const type = typeInput.value;

    // If no filters → show table, hide AJAX
    if (!location && !min && !max && !type) {
        resultBox.innerHTML = "";
        table.style.display = "table";
        return;
    }

    table.style.display = "none";

    fetch(`../public/search.php?location=${encodeURIComponent(location)}&min=${min}&max=${max}&type=${encodeURIComponent(type)}`)
        .then(res => res.json())
        .then(data => {
            resultBox.innerHTML = "";

            if (data.length === 0) {
                resultBox.innerHTML = "<p>No results found</p>";
                return;
            }

            data.forEach(p => {
                resultBox.innerHTML += `
                    <p>
                        <a href="../public/view.php?id=${p.id}">
                            <strong>${p.title}</strong> |
                            ${p.location} |
                            Rs. ${p.price} |
                            ${p.type}
                        </a>
                    </p>
                `;
            });
        });
}
