<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="../style.css">

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
    <div class="co">
      <div class="options">
        <h4 class="dash-title"><i class="fa-solid fa-user-tie"> </i> dashboard enseignants</h4>
        <a href="dashprof.html"> <p class="select"><i class="fa-solid fa-chart-line"></i> Profil de l'enseignants</p></a>
        <a href="etudianten.html"> <p class="select"><i class="fa-solid fa-chart-line"></i> Liste des Étudiants</p></a>
        <a href="moyenne.html"><p class="select"><i class="fa-solid fa-chalkboard-user"></i> Calcul des Moyennes</p></a>
      </div>
<div class="main-content">
   <section class="student-management">
    <h2 class="tit">Gestion des Étudiants</h2>

    <div class="add-student">
        <button class="add-btn">Ajouter un étudiant</button>
    </div>
    
    <div class="search-student">
        <h3>Rechercher un étudiant</h3>
        <input type="text" placeholder="Rechercher par nom, matricule...">
        <button class="search-btn">Rechercher</button>
    </div>
    
    <div class="student-list">
        <h3>Liste des Étudiants</h3>
        <table class="students-table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Matricule</th>
                    <th>Section</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Jean Dupont</td>
                    <td>20220101</td>
                    <td>ISIL C</td>
                    <td>Actif</td>
                    <td>
                        <button class="edit-btn">Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr>
                    <td>Marie Martin</td>
                    <td>20220202</td>
                    <td>ISIL C</td>
                    <td>Actif</td>
                    <td>
                        <button class="edit-btn">Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                   </tbody>
        </table>
    </div>
</section>
    </div>
    </div>
</body>
</html>