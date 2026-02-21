<?php
// inscription_index.php
// Simplifié: redirige vers le formulaire d'inscription qui charge toutes les filières.
header('Location: inscription.html');
exit;
?>
        
        label {
            display: block;
            margin: 15px 0 5px;
            font-weight: bold;
            color: #ccc;
        }
        
        input, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: none;
            border-radius: 8px;
            background: rgba(255,255,255,0.15);
            color: white;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        select option {
            background: #1e3a0a;
            color: white;
            padding: 10px;
        }
        
        input::placeholder {
            color: #aaa;
        }
        
        button {
            width: 100%;
            padding: 15px;
            background: #d67c00;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
        }
        
        button:hover {
            background: #b86a00;
        }

        .success-message {
            background: rgba(144, 238, 144, 0.2);
            border: 2px solid #90EE90;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: #90EE90;
            text-align: center;
        }
    </style>
</head>
<body>

<header>
    <div class="logo-container">
        <img src="logo_udo.png" alt="Logo UDO">
        <span class="logo-text">UDO</span>
    </div>
    <nav>
        <a href="index.html">Accueil</a>
        <a href="apropos.html">À propos</a>
        <a href="formations.html">Formations</a>
        <a href="filiere.html">Filières</a>
        <a href="contact.html">Contact</a>
        <a href="login.php">Connexion</a>
    </nav>
</header>

<div class="container">
    <h2>📝 Inscription Étudiant</h2>

    <?php if (count($filieres) > 0): ?>
        <div class="success-message">
            ✓ <?php echo count($filieres); ?> filière(s) disponible(s)
        </div>
    <?php endif; ?>

    <form action="inscription_traitement.php" method="POST" enctype="multipart/form-data">
        <label>Nom</label>
        <input type="text" name="nom" required>

        <label>Prénom</label>
        <input type="text" name="prenom" required>

        <label>Date de naissance</label>
        <input type="date" name="date_naissance" required>

        <label>Sexe</label>
        <select name="sexe" required>
            <option value="">Sélectionner</option>
            <option value="Masculin">Masculin</option>
            <option value="Féminin">Féminin</option>
        </select>

        <label>Téléphone</label>
        <input type="tel" name="telephone" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <!-- Filière chargée dynamiquement -->
        <label>Filière</label>
        <select name="filiere" id="filiere" required>
            <option value="">Sélectionner une filière</option>
            <?php foreach ($filieres as $filiere): ?>
                <option value="<?php echo htmlspecialchars($filiere['nom']); ?>">
                    <?php echo htmlspecialchars($filiere['nom']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Niveau</label>
        <select name="niveau" required>
            <option value="L1">L1 - Licence 1ère année</option>
            <option value="L2">L2 - Licence 2ème année</option>
            <option value="L3">L3 - Licence 3ème année</option>
            <option value="M1">M1 - Master 1ère année</option>
            <option value="M2">M2 - Master 2ème année</option>
        </select>

        <label>Document (PDF - max 2 Mo)</label>
        <input type="file" name="document" accept="application/pdf" required>

        <label>Photo (JPG/PNG - max 2 Mo)</label>
        <input type="file" name="photo" accept="image/*" required>

        <label>Combien font 5 + 3 ? (anti-robot)</label>
        <input type="text" name="anti_spam" required>

        <button type="submit">Valider mon inscription</button>
    </form>
</div>

</body>
</html>

<?php
$conn->close();
?>
