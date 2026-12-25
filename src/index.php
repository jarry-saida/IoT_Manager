<? 

include 'connect.php';

$QueryTotal = "SELECT COUNT(*) AS total  FROM Devices";
$result = mysqli_query($con, $QueryTotal);
$row = mysqli_fetch_assoc($result);

$QueryActif = " SELECT Etat ,count(*) AS nbrActif FROM Devices  WHERE Etat = 'En ligne' GROUP BY Etat";
$resultEn = mysqli_query($con, $QueryActif);
$rowEn = mysqli_fetch_assoc($resultEn);

$QueryMai = " SELECT Etat ,count(*) AS nbrMai FROM Devices  WHERE Etat = 'En maintenance' GROUP BY Etat";
$resultMai = mysqli_query($con, $QueryMai);
$rowMai = mysqli_fetch_assoc($resultMai);

$QueryHors = " SELECT Etat ,count(*) AS nbrHors FROM Devices  WHERE Etat = 'Hors ligne' GROUP BY Etat";
$resultHors = mysqli_query($con, $QueryHors);
$rowHors = mysqli_fetch_assoc($resultHors);


// var_dump($rowDevices);



?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Manager</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-100 text-slate-800">

<div class="min-h-screen flex">

    <aside class="w-64 bg-slate-900 text-white p-6 hidden md:flex flex-col">

        <h1 class="text-2xl font-bold mb-10">
            <span class="text-cyan-400">●</span> IoT Manager
        </h1>

        <p class="text-xs text-slate-400 mb-4">MENU PRINCIPAL</p>

        <nav class="flex flex-col gap-3">

            <a href="../index.php"
               class="bg-slate-700 p-3 rounded-lg text-white">
                ▦ Dashboard
            </a>

            <a href="../devices.php"
               class="p-3 rounded-lg hover:bg-slate-700">
                ◈ Équipements
            </a>

        </nav>

        <div class="mt-auto border-t border-slate-700 pt-5">
            <p class="font-semibold">Administrateur</p>
            <p class="text-sm text-slate-400">Gestion du système</p>
        </div>

    </aside>

    <main class="flex-1 p-6 md:p-10">

        <header class="flex justify-between items-center mb-8">

            <div>
                <p class="text-sm text-slate-500 mb-2">
                    Accueil / Dashboard
                </p>

                <h2 class="text-3xl font-bold">
                    Dashboard
                </h2>
            </div>

            <div class="flex items-center gap-3">
                <div class="bg-blue-100 text-blue-700 rounded-full w-10 h-10 flex items-center justify-center font-bold">
                    A
                </div>

                <span class="font-medium hidden sm:block">Admin</span>
            </div>

        </header>

        <section class="bg-slate-900 text-white p-7 rounded-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-5 mb-8">

            <div>
                <h2 class="text-2xl font-bold mb-2">
                    Bienvenue sur IoT Manager 👋
                </h2>

                <p class="text-slate-300">
                    Gérez et surveillez vos équipements IoT.
                </p>
            </div>

            <a href="../create.php" class="bg-cyan-600 hover:bg-cyan-700 px-5 py-3 rounded-lg font-medium text-white">
                + Ajouter un équipement
            </a>

        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-slate-500 text-sm mb-3">
                    Total équipements
                </p>

                <h3 class="text-3xl font-bold"><?echo $row["total"] ?? 0;?></h3>

                <p class="text-xs text-slate-400 mt-2">
                    Équipements enregistrés
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-green-600 text-sm mb-3">
                    ● En ligne
                </p>

                <h3 class="text-3xl font-bold"><?echo $rowEn['nbrActif'] ?? 0?></h3>

                <p class="text-xs text-slate-400 mt-2">
                    Équipements actifs
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-red-600 text-sm mb-3">
                    ● Hors ligne
                </p>

                <h3 class="text-3xl font-bold"><?echo $rowHors['nbrHors'] ?? 0?></h3>

                <p class="text-xs text-slate-400 mt-2">
                    Équipements inactifs
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <p class="text-amber-600 text-sm mb-3">
                    ⚙ Maintenance
                </p>

                <h3 class="text-3xl font-bold"><?echo $rowMai['nbrMai'] ?? 0?></h3>

                <p class="text-xs text-slate-400 mt-2">
                    En cours de maintenance
                </p>
            </div>

        </section>
       
        <footer class="text-center text-slate-400 text-sm mt-8">
            © 2026 IoT Manager - Gestion des équipements IoT
        </footer>

    </main>

</div>

</body>
</html>
