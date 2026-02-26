<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin — Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-purple-800 text-white px-8 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">BigDeal Admin</h1>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="bg-white text-purple-800 px-4 py-2 rounded-lg font-medium hover:bg-gray-100">
                Déconnexion
            </button>
        </form>
    </nav>

    <div class="p-10">
        <h2 class="text-2xl font-bold text-gray-800">Bienvenue sur le Dashboard 👋</h2>
        <p class="text-gray-500 mt-2">Vous êtes connecté en tant qu'administrateur.</p>
    </div>

</body>
</html>
