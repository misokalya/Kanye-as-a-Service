<!-- site by Misokalya Kimiti -->
<!-- misokalya@yahoo.com -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kanye-REST API &middot; Random Quotes from Kanye West</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="w-full max-w-xl text-center">
    
    <h1 class="text-3xl font-extrabold text-gray-800 mb-6">
        Random Quotes from Kanye West
    </h1>

    <button
        onclick="loadData()"
        class="mb-6 border-2 border-black text-black px-6 py-2 rounded-lg
           hover:bg-black hover:text-white transition">
        Load Quote
    </button>

    <div id="results"></div>
</div>


<script>
function loadData() {
    const results = document.getElementById("results");
    results.innerHTML = `<p class="text-gray-500">Loading...</p>`;

    fetch("fetch.php", {
        headers: { "Accept": "application/json" }
    })
    .then(res => res.json())
    .then(data => {
        if (!data.quote) {
            throw new Error("Invalid response format");
        }

        results.innerHTML = `
        <div class="bg-white p-10 rounded-2xl shadow-lg relative">
        <!-- Opening quote -->
        <span class="absolute -top-6 -left-4 text-9xl text-gray-600 leading-none select-none">
            “
        </span>

        <!-- Quote text -->
        <p class="text-2xl font-semibold text-gray-800 px-6">
            ${data.quote}
        </p>

        <!-- Closing quote -->
        <span class="absolute -bottom-10 -right-4 text-9xl text-gray-600 leading-none select-none">
            ”
        </span>
    </div>
        `;
    })
    .catch(err => {
        results.innerHTML = `
            <p class="text-red-600 font-semibold">
                ${err.message}
            </p>
        `;
        console.error(err);
    });
}
</script>

<footer class="absolute bottom-4 w-full text-center text-sm text-gray-500">
    REST API: <a href="https://github.com/ajzbc/kanye.rest">ajzbc</a>
    <br>
    © <span id="year"></span> <a href="https://github.com/misokalya">Miso Kimiti</a>. All rights reserved.
</footer>

<script>
    document.getElementById("year").textContent = new Date().getFullYear();
</script>

</body>
</html>
