<?php
include 'connect.php';
session_start();

$queryLocations = "SELECT Nom,Id FROM Locations";
$resultLocations = mysqli_query($con, $queryLocations);
// $queryLocal = "SELECT Id_Locations FROM Devices";
// $resultLocal = mysqli_query($con, $queryLocal);
// var_dump($resultLocations);
// echo $_SESSION['erreur'];
// unset($_SESSION['erreur']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un équipement - IoT Manager</title>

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
               class="p-3 rounded-lg hover:bg-slate-700">
                ▦ Dashboard
            </a>

            <a href="../devices.php"
               class="bg-slate-700 p-3 rounded-lg text-white">
                ◈ Équipements
            </a>

            <a href="../filter.php"
               class="p-3 rounded-lg hover:bg-slate-700">
                ◈ Filter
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
                    Accueil / Équipements / Ajouter
                </p>

                <h2 class="text-3xl font-bold">
                    Ajouter un équipement
                </h2>
            </div>

            <div class="flex items-center gap-3">
                <div class="bg-blue-100 text-blue-700 rounded-full w-10 h-10 flex items-center justify-center font-bold">
                    A
                </div>

                <span class="font-medium hidden sm:block">Admin</span>
            </div>

        </header>

        <section class="bg-white p-6 md:p-8 rounded-xl shadow-sm max-w-3xl">

            <div class="mb-6">
                <h2 class="text-xl font-bold">
                    Informations de l'équipement
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Remplissez les informations pour enregistrer un nouvel équipement.
                </p>
            </div>

            <form action="../validation.php" method="POST" class="space-y-5">

                <div>
                    <label for="nom" class="block text-sm font-medium mb-2">
                        Nom de l'équipement
                    </label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        placeholder="Ex : Ordinateur"
                        
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-cyan-600 focus:ring-2 focus:ring-cyan-100"
                    >
                    <?if (isset($_SESSION['erreurNom'])) {?>
                        <p class="text-red-500"><?
                        echo $_SESSION['erreurNom'];
                        unset($_SESSION['erreurNom']);?>
                        </p>
                    <?}?>

                </div>

                <div>
                    <label for="numero_serie" class="block text-sm font-medium mb-2">
                        Numéro de série
                    </label>

                    <input
                        type="text"
                        id="numero_serie"
                        name="numero_serie"
                        placeholder="Ex : SN123456"
                        
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 outline-none focus:border-cyan-600 focus:ring-2 focus:ring-cyan-100"
                    >
                    <?if (isset($_SESSION['erreurNS'])) {?>
                        <p class="text-red-500"><?
                        echo $_SESSION['erreurNS'];
                        unset($_SESSION['erreurNS']);?>
                        </p>
                    <?}?>
                </div>

                <div>
                    <label for="etat" class="block text-sm font-medium mb-2">
                        État
                    </label>

                    <select
                        id="etat"
                        name="etat"
                        
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white outline-none focus:border-cyan-600 focus:ring-2 focus:ring-cyan-100"
                    >
                        <option value="">Choisir un état</option>
                        <option value="En ligne">En ligne</option>
                        <option value="Hors ligne">Hors ligne</option>
                        <option value="En maintenance">En maintenance</option>
                    </select>
                    <?if (isset($_SESSION['erreurEt'])) {?>
                        <p class="text-red-500"><?
                        echo $_SESSION['erreurEt'];
                        unset($_SESSION['erreurEt']);?>
                        </p>
                    <?}?>
                </div>

                <div>
                    <label for="id_location" class="block text-sm font-medium mb-2">
                        Lieu
                    </label>

                    <select
                        id="id_location"
                        name="id_location"
                        
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 bg-white outline-none focus:border-cyan-600 focus:ring-2 focus:ring-cyan-100"
                    >
                        <option value="">Choisir un lieu</option>

                        <?for($i = 0;$i<mysqli_num_rows($resultLocations);$i++){
                            $Local = mysqli_fetch_assoc($resultLocations);
                        ?>
                            <option value="<?
                            // $idLocal = mysqli_fetch_assoc($resultLocal);
                            echo  $Local['Id'];?>">
                                <?
                                // var_dump($Local) ;
                                echo  $Local['Nom'];
                                ?>
                            </option>
                        <?}?>
                    </select>
                    <?if (isset($_SESSION['erreurLo'])) {?>
                        <p class="text-red-500"><?
                        echo $_SESSION['erreurLo'];
                        unset($_SESSION['erreurLo']);?>
                        </p>
                    <?}?>
                </div>

                <div class="flex justify-end gap-3 pt-5 border-t border-slate-200">

                    <a href="../devices.php"
                       class="px-5 py-3 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-medium">
                        Annuler
                    </a>

                    <button
                        type="submit"
                        name="btnAjouter"
                        class="bg-cyan-600 hover:bg-cyan-700 text-white px-5 py-3 rounded-lg font-medium">
                        + Ajouter l'équipement
                    </button>

                </div>

            </form>

        </section>

        <footer class="text-center text-slate-400 text-sm mt-8">
            © 2026 IoT Manager - Gestion des équipements IoT
        </footer>

    </main>

</div>

</body>
</html>
