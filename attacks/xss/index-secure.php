<?php include '../../nav.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Démo XSS - Version Sécurisée</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #2ecc71, #27ae60, #16a085, #1abc9c);
            animation: shimmer 3s ease-in-out infinite;
        }

        @keyframes shimmer {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .security-badge {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
            animation: glow 2s infinite alternate;
        }

        @keyframes glow {
            from { box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3); }
            to { box-shadow: 0 4px 25px rgba(46, 204, 113, 0.5); }
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            justify-content: center;
        }

        .nav-btn {
            text-decoration: none;
            display: inline-block;
        }

        .nav-btn button {
            padding: 15px 25px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .nav-btn button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-vulnerable {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            color: white;
        }

        .btn-secure {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
        }

        .security-info {
            background: linear-gradient(45deg, #3498db, #2980b9);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }

        .info-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .security-features {
            background: #ecf0f1;
            padding: 20px;
            border-radius: 12px;
            margin-top: 15px;
        }

        .security-features h4 {
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 10px;
        }

        .feature-list li {
            padding: 8px 0;
            color: #2c3e50;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .feature-list li i {
            color: #27ae60;
            width: 18px;
            font-size: 16px;
        }

        .code-example {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
            font-family: 'Courier New', monospace;
            text-align: left;
            border-left: 4px solid #3498db;
            font-size: 13px;
        }

        .form-section {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }

        .form-title {
            color: #2c3e50;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 16px;
        }

        textarea {
            width: 100%;
            min-height: 120px;
            padding: 15px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            font-size: 16px;
            font-family: inherit;
            resize: vertical;
            transition: all 0.3s ease;
            background: white;
        }

        textarea:focus {
            outline: none;
            border-color: #2ecc71;
            box-shadow: 0 0 0 3px rgba(46, 204, 113, 0.1);
            transform: translateY(-1px);
        }

        .submit-btn {
            background: linear-gradient(45deg, #2ecc71, #27ae60);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(46, 204, 113, 0.3);
        }

        .results-section {
            background: #fff;
            border: 2px solid #2ecc71;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.1);
        }

        .results-title {
            color: #2c3e50;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .comment-display {
            background: #f4fff4;
            border: 2px dashed #2ecc71;
            border-radius: 10px;
            padding: 20px;
            min-height: 60px;
            font-size: 16px;
            line-height: 1.5;
            position: relative;
            word-wrap: break-word;
        }

        .comment-display::before {
            content: '🛡️ Zone sécurisée - HTML échappé';
            position: absolute;
            top: -10px;
            left: 15px;
            background: #2ecc71;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
        }

        .empty-state {
            color: #7f8c8d;
            font-style: italic;
            text-align: center;
            padding: 20px;
        }

        .shield-icon {
            font-size: 24px;
            animation: rotate 4s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body style="padding-top: 70px;">
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-shield-alt shield-icon"></i> Démo XSS</h1>
            <div class="security-badge">
                <i class="fas fa-check-circle"></i> Version Sécurisée
            </div>
        </div>

        <div class="nav-buttons">
            <a href="index.php" class="nav-btn">
                <button class="btn-vulnerable">
                    <i class="fas fa-unlock"></i> Version Vulnérable
                </button>
            </a>
            <a href="index-secure.php" class="nav-btn">
                <button class="btn-secure">
                    <i class="fas fa-shield-alt"></i> Version Sécurisée
                </button>
            </a>
        </div>

        <div class="security-info">
            <div class="info-content">
                <i class="fas fa-lock" style="font-size: 24px;"></i>
                <div>
                    <strong>Protection XSS Active !</strong><br>
                    Cette page utilise htmlspecialchars() pour échapper tout contenu HTML/JavaScript malveillant.
                </div>
            </div>
            <div class="security-features">
                <h4><i class="fas fa-cogs"></i> Mécanismes de protection implémentés :</h4>
                <ul class="feature-list">
                    <li><i class="fas fa-check"></i> Échappement HTML avec htmlspecialchars()</li>
                    <li><i class="fas fa-check"></i> Protection contre les balises malveillantes</li>
                    <li><i class="fas fa-check"></i> Encodage des caractères spéciaux</li>
                    <li><i class="fas fa-check"></i> Flag ENT_QUOTES pour les guillemets</li>
                    <li><i class="fas fa-check"></i> Encodage UTF-8 sécurisé</li>
                    <li><i class="fas fa-check"></i> Prévention d'exécution JavaScript</li>
                </ul>
                <div class="code-example">
                    <strong>Code sécurisé utilisé :</strong><br>
                    $commentaire = htmlspecialchars($_POST['commentaire'], ENT_QUOTES, 'UTF-8');<br>
                    echo $commentaire;
                </div>
            </div>
        </div>

        <div class="form-section">
            <h2 class="form-title">
                <i class="fas fa-comment-dots"></i> Laissez un commentaire
            </h2>
            <form method="POST">
                <div class="form-group">
                    <label for="commentaire">
                        <i class="fas fa-pencil-alt"></i> Votre commentaire :
                    </label>
                    <textarea 
                        name="commentaire" 
                        id="commentaire" 
                        placeholder="Écrivez votre commentaire ici... Même les balises HTML seront affichées en toute sécurité !"
                    ></textarea>
                </div>
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Publier le commentaire
                </button>
            </form>
        </div>

        <div class="results-section">
            <h2 class="results-title">
                <i class="fas fa-eye"></i> Commentaire affiché (sécurisé)
            </h2>
            <div class="comment-display">
                <?php
                if (!empty($_POST['commentaire'])) {
                    // 🔐 Échapper les balises HTML et JavaScript pour prévenir XSS
                    $commentaire = htmlspecialchars($_POST['commentaire'], ENT_QUOTES, 'UTF-8');
                    echo $commentaire;
                } else {
                    echo '<div class="empty-state">Aucun commentaire affiché. Soumettez le formulaire ci-dessus pour voir le résultat sécurisé.</div>';
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
