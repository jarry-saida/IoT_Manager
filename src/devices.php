<?php 
include 'connect.php';
$QueryDevices = "SELECT d.Nom,d.Numero_serie,d.Etat,l.Nom  FROM Devices d INNER JOIN Locations l ON d.Id_Locations = l.Id ";
$resultDevices = mysqli_query($con,$QueryDevices);
$rowDevices = mysqli_fetch_all($resultDevices);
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
                        for ($i=0;$i< mysqli_num_rows($resultDevices) ; $i++) {?>

                        <tr class="border-b border-slate-100 hover:bg-slate-50">

                            <td class="p-4 font-semibold"><?echo $rowDevices[$i][0];?></td>

                            <td class="p-4"><?echo  $rowDevices[$i][1];?></td>

                            <td class="p-4">
                                <?
                                    $colorMai = 'text-amber-600 bg-amber-100';
                                    $colorEn = 'bg-green-100 text-green-700';
                                    $colorHors = 'bg-red-100 text-red-600';
                                    $result = match($rowDevices[$i][2]) {
                                        'En ligne' => $colorEn,
                                        'En maintenance' => $colorMai,
                                        'Hors ligne' => $colorHors,
                                    };
                                ?>
                                <span class="<?= $result ?> px-3 py-1 rounded-full text-xs">●<?echo $rowDevices[$i][2];?>
                                </span>
                            </td>

                            <td class="p-4"><?echo  $rowDevices[$i][3];?></td>

                            <td class="p-4">
                                <div class="flex gap-3">
                                    <a href="devices/edit.php?id=1"
                                       class="text-blue-600 font-medium">
                                        Modifier
                                    </a>

                                    <a href="devices/delete.php?id=1"
                                       class="text-red-600 font-medium">
                                        Supprimer
                                    </a>
                                </div>
                            </td>

                        </tr>
                        <?}?>
                    </tbody>

                </table>

            </div>
    <footer class="text-center text-slate-400 text-sm mt-8">
            © 2026 IoT Manager - Gestion des équipements IoT
    </footer>            
    </main>

</div>

</body>
</html>
           