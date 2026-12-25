<?php 
include 'connect.php';
include 'filter.php';
// $QueryDevices = "SELECT l.Nom  FROM Locations l INNER JOIN Devices d ON d.Id_Locations = l.Id ";
// $resultDevices = mysqli_query($con,$QueryDevices);
// $rowDevices = mysqli_fetch_all($resultDevices,MYSQLI_ASSOC);
// var_dump($rowDevices);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devices</title>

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
               class="p-3 rounded-lg text-white">
                ▦ Dashboard
            </a>

            <a href="../devices.php"
               class="bg-slate-700 p-3 rounded-lg hover:bg-slate-700">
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
                    Accueil / Équipements
                </p>

                <h2 class="text-3xl font-bold">
                    Équipements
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
        <section class="bg-white p-6 rounded-xl shadow-sm">

            <div class="flex flex-col sm:flex-row justify-between gap-4 mb-6">

                <div>
                    <h2 class="text-xl font-bold">
                        Liste des équipements
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Gérez vos équipements IoT.
                    </p>
                </div>

            </div>

            <form action="devices.php" method="GET"
                  class="flex flex-col md:flex-row gap-3 mb-6">

                <input type="text"
                        name="search"
                        placeholder="Rechercher un équipement..."
                        class="flex-1 border border-slate-300 rounded-lg
                        px-4 py-3 outline-none focus:border-cyan-600">

                <select name="etat"
                        class="border border-slate-300 rounded-lg
                        px-4 py-3 bg-white">

                    <option value="">Tous les états</option>
                    <option value="En ligne">En ligne</option>
                    <option value="Hors ligne">Hors ligne</option>
                    <option value="En maintenance">En maintenance</option>

                </select>

                <button type="submit" name="btnSubmit"
                        class="bg-cyan-600 hover:bg-cyan-700
                        text-white px-5 py-3 rounded-lg">
                    Rechercher
                </button>

            </form>

            
        </section>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-slate-50 text-slate-500 text-sm">
                        <tr>
                            <th class="p-4">Équipement</th>
                            <th class="p-4">Numéro de série</th>
                            <th class="p-4">État</th>
                            <th class="p-4">Lieu</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="text-sm">
                        
                        <?
                        for ($i=0;$i< mysqli_num_rows($resultDevicesF) ; $i++) {?>

                        <tr class="border-b border-slate-100 hover:bg-slate-50">

                            <td class="p-4 font-semibold"><?echo $rowDevicesF[$i]['Nom'];?></td>

                            <td class="p-4"><?echo  $rowDevicesF[$i]['Numero_serie'];?></td>

                            <td class="p-4">
                                <?
                                    $colorMai = 'text-amber-600 bg-amber-100';
                                    $colorEn = 'bg-green-100 text-green-700';
                                    $colorHors = 'bg-red-100 text-red-600';
                                    $result = match($rowDevicesF[$i]['Etat']) {
                                        'En ligne' => $colorEn,
                                        'En maintenance' => $colorMai,
                                        'Hors ligne' => $colorHors,
                                    };
                                ?>
                                <span class="<?= $result ?> px-3 py-1 rounded-full text-xs">●<?echo $rowDevicesF[$i]['Etat'];?>
                                </span>
                            </td>
                            <? if (!empty($rowDevicesF[$i]['Lieu'])) {?>
                            <td class="p-4"><?= $rowDevicesF[$i]['Lieu']?></td>
                            <?}?>
                                
                            <td class="p-4">
                            <div class="flex gap-3">

                                <form action="edit.php" method="POST">
                                    <input type="hidden" name="id" value="<? ?>">

                                    <input type="submit" value="Modifier"
                                        class="text-blue-600 font-medium cursor-pointer">
                                </form>

                                <form action="delete.php" method="POST">
                                    <input type="hidden" name="id" value="<?= $rowDevicesF[$i]['Id'] ?>">

                                    <input type="submit" value="Supprimer"
                                        class="text-red-600 font-medium cursor-pointer">
                                </form>

                            </div>
                            </td>

                        </tr>
                        <?}?>
                    </tbody>

                </table>
                <?
                if (mysqli_num_rows($resultDevicesF) === 0) {?>
                    <div class="flex flex-col items-center justify-center p-8 text-center bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-gray-500 text-lg font-medium">
                            Aucun résultat trouvé pour ce filtre.
                        </p>
                        <p class="text-gray-400 text-sm mt-2">
                            Essayez un autre filtre pour trouver ce que vous cherchez.
                        </p>
                    </div>
                <?}?>
            </div>
    <footer class="text-center text-slate-400 text-sm mt-8">
            © 2026 IoT Manager - Gestion des équipements IoT
    </footer>            
    </main>

</div>

</body>
</html>
           