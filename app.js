const q = document.getElementById("q");
const go = document.getElementById("go");
const status = document.getElementById("status");

const results = document.getElementById("results");
const resultsSection = document.getElementById("results-section");
const searchedWord = document.getElementById("searched-word");
const resultCount = document.getElementById("result-count");

async function loadData(word) {

    const searchWord = word.trim();

    // Clear previous results
    results.textContent = "";
    resultsSection.hidden = true;

    if (searchWord === "") {
        status.textContent = "Please enter a word to search.";
        return;
    }

    status.textContent = "Searching...";
    go.disabled = true;

    try {

        // Send the search word to PHP
        const response = await fetch(
            "api.php?q=" + encodeURIComponent(searchWord)
        );

        const data = await response.json();

        // Handle server errors
        if (!response.ok) {
            throw new Error(data.error || "Something went wrong.");
        }

        // Display no-results message
        if (data.items.length === 0) {
            status.textContent = "No synonyms found for '" + searchWord + "'.";
            return;
        }

        // Display the searched word
        searchedWord.textContent = "Synonyms for '" + searchWord + "'";

        // Display the number of results
        resultCount.textContent = data.count + " synonyms";

        // Create a card for each synonym
        for (const item of data.items) {

            const li = document.createElement("li");

            li.textContent = item.name;

            results.appendChild(li);
        }

        resultsSection.hidden = false;
        status.textContent = "";

    } catch (error) {

        status.textContent = "Error: " + error.message;
        results.textContent = "";
        resultsSection.hidden = true;

    } finally {

        go.disabled = false;

    }
}

// Search when button is clicked
go.addEventListener("click", function () {
    loadData(q.value);
});

// Search when Enter is pressed
q.addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
        loadData(q.value);
    }
});