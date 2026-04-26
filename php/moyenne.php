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
                      <a href="dashprof.html"> <p class="select"><i class="fa-solid fa-chart-line"></i> Profil de l'Enseignant</p></a>
                <a href="etudianten.html"> <p class="select"><i class="fa-solid fa-chart-line"></i> Liste des Étudiants</p></a>
        <a href="moyenne.html"><p class="select"><i class="fa-solid fa-chalkboard-user"></i> Calcul des Moyennes</p></a>
     </div>
<div class="main-content">


    <section class="grade-entry">
    <h2 class="section-title">Saisie des Notes</h2>

    <form class="grades-form">
        <div class="form-group">
            <label for="student">Sélectionner l'Étudiant :</label>
            <select id="student" name="student" required>
                <option value="jean">Jean Dupont</option>
                <option value="marie">Marie Martin</option>
                <option value="pierre">Pierre Durand</option>
                <!-- Ajouter d'autres étudiants ici -->
            </select>
        </div>

        <div class="form-group">
            <label for="subject">Sélectionner la Matière :</label>
            <select id="subject" name="subject" required>
                <option value="math">Mathématiques</option>
                <option value="cs">Informatique</option>
                <option value="phy">Physique</option>
                <!-- Ajouter d'autres matières ici -->
            </select>
        </div>

        <div class="form-group">
            <label for="exam">Note de l'Examen :</label>
            <input type="number" id="exam" name="exam" min="0" max="20" placeholder="Note de l'examen" required>
        </div>

        <div class="form-group">
            <label for="assignment">Note du Devoir :</label>
            <input type="number" id="assignment" name="assignment" min="0" max="20" placeholder="Note du devoir" required>
        </div>

        <div class="form-group">
            <label for="project">Note du Projet :</label>
            <input type="number" id="project" name="project" min="0" max="20" placeholder="Note du projet" required>
        </div>

        <div class="form-group">
            <label for="average">Moyenne :</label>
            <input type="text" id="average" name="average" readonly placeholder="Moyenne calculée" class="readonly">
        </div>

        <div class="form-group">
            <button type="submit" class="btn-submit">Sauvegarder les Notes</button>
        </div>
    </form>
</section>


    </div>
    </div>
</body>
</html>