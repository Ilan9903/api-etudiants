<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Interface Blade - Étudiants</title>
    <style>body{font-family:sans-serif; padding:20px;} input, button{margin:5px; padding:5px;}</style>
</head>
<body>
    <h2>Gestion des Étudiants (Laravel Blade)</h2>
    
    <form id="studentForm" onsubmit="saveStudent(event)">
        <input type="text" id="prenom" placeholder="Prénom" required>
        <input type="text" id="nom" placeholder="Nom" required>
        <input type="number" id="age" placeholder="Âge" required>
        <input type="email" id="email" placeholder="Email" required>
        <input type="text" id="filiere" placeholder="Filière" required>
        <button type="submit">Ajouter</button>
    </form>

    <ul id="studentList" style="margin-top:20px; line-height: 1.8;"></ul>

    <script>
        // La magie de Blade : on génère l'URL de l'API dynamiquement
        const API_URL = "{{ url('/api/students') }}";

        async function loadStudents() {
            const res = await fetch(API_URL);
            const students = await res.json();
            document.getElementById('studentList').innerHTML = students.map(s => 
                `<li>
                    <b>${s.prenom} ${s.nom}</b> (${s.age} ans) - ${s.filiere} | ${s.email}
                    <button onclick="deleteStudent(${s.id})" style="color:red; cursor:pointer;">X</button>
                </li>`
            ).join('');
        }

        async function saveStudent(e) {
            e.preventDefault();
            await fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    prenom: document.getElementById('prenom').value,
                    nom: document.getElementById('nom').value,
                    age: document.getElementById('age').value,
                    email: document.getElementById('email').value,
                    filiere: document.getElementById('filiere').value
                })
            });
            document.getElementById('studentForm').reset();
            loadStudents();
        }

        async function deleteStudent(id) {
            await fetch(`${API_URL}/${id}`, { method: 'DELETE' });
            loadStudents();
        }

        loadStudents(); // Chargement au démarrage
    </script>
</body>
</html>
