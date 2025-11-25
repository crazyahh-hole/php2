<?php
session_start();

// Frågebank med 20 frågor
// Frågebank med 36 frågor
$allQuestions = [
    [
        'question' => 'Vad står PHP för?',
        'options' => ['Personal Home Page', 'PHP: Hypertext Preprocessor', 'Private Hosting Protocol', 'Pretty HTML Pages'],
        'correct' => 1
    ],
    [
        'question' => 'Vilket tecken används för att starta en variabel i PHP?',
        'options' => ['@', '#', '$', '&'],
        'correct' => 2
    ],
    [
        'question' => 'Hur skriver man ut text i PHP?',
        'options' => ['print()', 'echo', 'console.log()', 'Både A och B'],
        'correct' => 3
    ],
    [
        'question' => 'Vilken filändelse måste PHP-filer ha?',
        'options' => ['.html', '.php', '.txt', '.code'],
        'correct' => 1
    ],
    [
        'question' => 'Var körs PHP-kod?',
        'options' => ['I webbläsaren', 'På servern', 'I databasen', 'På användarens dator'],
        'correct' => 1
    ],
    [
        'question' => 'Vilken operator används för att jämföra om två värden är lika?',
        'options' => ['=', '==', '===', 'Både B och C'],
        'correct' => 3
    ],
    [
        'question' => 'Hur kommenterar man på en rad i PHP?',
        'options' => ['<!-- kommentar -->', '// kommentar', '/* kommentar */', '# kommentar'],
        'correct' => 1
    ],
    [
        'question' => 'Vilken superglobal används för att hämta data från ett formulär med method="post"?',
        'options' => ['$_GET', '$_POST', '$_REQUEST', '$_FORM'],
        'correct' => 1
    ],
    [
        'question' => 'Hur skapar man en array i PHP?',
        'options' => ['$arr = []', '$arr = array()', 'Både A och B', '$arr = new Array()'],
        'correct' => 2
    ],
    [
        'question' => 'Vilken loop används för att gå igenom alla element i en array?',
        'options' => ['for', 'while', 'foreach', 'loop'],
        'correct' => 2
    ],
    [
        'question' => 'Hur definierar man en funktion i PHP?',
        'options' => ['function namn() {}', 'def namn() {}', 'func namn() {}', 'fun namn() {}'],
        'correct' => 0
    ],
    [
        'question' => 'Vad returnerar följande kod: strlen("Hello")?',
        'options' => ['4', '5', '6', 'Fel'],
        'correct' => 1
    ],
    [
        'question' => 'Hur startar man en session i PHP?',
        'options' => ['start_session()', 'session_start()', 'begin_session()', 'new Session()'],
        'correct' => 1
    ],
    [
        'question' => 'Vilken datatyp är true och false?',
        'options' => ['String', 'Integer', 'Boolean', 'Binary'],
        'correct' => 2
    ],
    [
        'question' => 'Hur konkatenerar (slår ihop) man strängar i PHP?',
        'options' => ['+', '.', '&', ','],
        'correct' => 1
    ],
    [
        'question' => 'Vad gör funktionen isset()?',
        'options' => ['Sätter ett värde', 'Kollar om en variabel existerar', 'Skapar en variabel', 'Raderar en variabel'],
        'correct' => 1
    ],
    [
        'question' => 'Vilket är rätt sätt att inkludera en fil i PHP?',
        'options' => ['import "file.php"', 'include "file.php"', 'require "file.php"', 'Både B och C'],
        'correct' => 3
    ],
    [
        'question' => 'Hur får man antalet element i en array?',
        'options' => ['count($array)', 'length($array)', 'size($array)', '$array.length'],
        'correct' => 0
    ],
    [
        'question' => 'Vad är skillnaden mellan == och ===?',
        'options' => ['Ingen skillnad', '=== kollar typ också', '== är snabbare', '=== används bara för strängar'],
        'correct' => 1
    ],
    [
        'question' => 'Hur skriver man en if-sats i PHP?',
        'options' => ['if $x > 5 then', 'if ($x > 5) {}', 'if x > 5:', 'if ($x > 5) then'],
        'correct' => 1
    ],
    [
        'question' => 'Vad betyder förkortningen PHP idag?',
        'options' => ['Personal Home Page', 'PHP: Hypertext Preprocessor', 'Private HTML Protocol', 'Professional Hypertext Pages'],
        'correct' => 1
    ],
    [
        'question' => 'Vem uppfann första versionen av PHP och när?',
        'options' => ['Rasmus Lerdorf, 1994', 'Brendan Eich, 1995', 'Guido van Rossum, 1991', 'James Gosling, 1995'],
        'correct' => 0
    ],
    [
        'question' => 'Vad är en page-controller?',
        'options' => ['En databas', 'En PHP-fil som hanterar logik för en specifik sida', 'En CSS-fil', 'Ett JavaScript-bibliotek'],
        'correct' => 1
    ],
    [
        'question' => 'Vad menas med cachning på klientsidan?',
        'options' => ['Att spara data på servern', 'Att webbläsaren sparar filer lokalt för snabbare laddning', 'Att rensa cookies', 'Att komprimera bilder'],
        'correct' => 1
    ],
    [
        'question' => 'Vad menas med cachning på serversidan?',
        'options' => ['Att spara data i webbläsaren', 'Att servern sparar genererad data för att undvika upprepade beräkningar', 'Att radera loggar', 'Att stänga av servern'],
        'correct' => 1
    ],
    [
        'question' => 'Vilka fyra sätt finns för att inkludera PHP-filer?',
        'options' => ['include, require, load, import', 'include, require, include_once, require_once', 'import, export, include, require', 'load, unload, include, exclude'],
        'correct' => 1
    ],
    [
        'question' => 'Vad är skillnaden mellan include och require?',
        'options' => ['Ingen skillnad', 'require ger fatal error om filen saknas, include ger warning', 'include är snabbare', 'require används bara för CSS'],
        'correct' => 1
    ],
    [
        'question' => 'Vad är Apache?',
        'options' => ['Ett programmeringsspråk', 'En webbserver som kör PHP', 'En databas', 'Ett operativsystem'],
        'correct' => 1
    ],
    [
        'question' => 'Vad är MySQL?',
        'options' => ['En webbserver', 'Ett relationsdatabashanteringssystem', 'Ett programmeringsspråk', 'En textredigerare'],
        'correct' => 1
    ],
    [
        'question' => 'Vad är MariaDB?',
        'options' => ['En fork av MySQL', 'Ett CMS-system', 'Ett PHP-ramverk', 'En webbläsare'],
        'correct' => 0
    ],
    [
        'question' => 'Vad är XAMPP?',
        'options' => ['Ett programmeringsspråk', 'Ett paket med Apache, MySQL, PHP och Perl', 'En databas', 'Ett operativsystem'],
        'correct' => 1
    ],
    [
        'question' => 'PhpMyAdmin används till att...',
        'options' => ['Redigera PHP-kod', 'Hantera MySQL-databaser via webbgränssnitt', 'Starta Apache', 'Skapa HTML-filer'],
        'correct' => 1
    ],
    [
        'question' => 'Vilka sätt kan du kommentera PHP-kod på?',
        'options' => ['//, #, /* */', '<!--, -->, //', 'Endast //', 'Endast /* */'],
        'correct' => 0
    ],
    [
        'question' => 'Varför använder man include_once istället för include?',
        'options' => ['Det är snabbare', 'För att undvika att inkludera samma fil flera gånger', 'Det är nyare syntax', 'Det fungerar inte'],
        'correct' => 1
    ],
    [
        'question' => 'Vad är fördelen med cachning?',
        'options' => ['Tar mer lagringsutrymme', 'Förbättrar prestanda och minskar laddningstid', 'Gör webbplatsen långsammare', 'Raderar data'],
        'correct' => 1
    ],
    [
        'question' => 'Vilken typ av server är Apache?',
        'options' => ['Mail-server', 'HTTP-server (webbserver)', 'FTP-server', 'DNS-server'],
        'correct' => 1
    ]
];

// Hantera quiz-start
if (isset($_POST['start_quiz'])) {
    $username = trim($_POST['username']);
    if (!empty($username)) {
        $_SESSION['username'] = htmlspecialchars($username);
        
        // Välj 10 slumpmässiga frågor
        $selectedKeys = array_rand($allQuestions, 10);
        $selectedQuestions = [];
        foreach ($selectedKeys as $key) {
            $selectedQuestions[] = $allQuestions[$key];
        }
        
        $_SESSION['quiz_questions'] = $selectedQuestions;
        $_SESSION['current_question'] = 0;
        $_SESSION['score'] = 0;
        $_SESSION['answers'] = [];
    }
}

// Hantera svar
if (isset($_POST['answer']) && isset($_SESSION['quiz_questions'])) {
    $currentQ = $_SESSION['current_question'];
    $userAnswer = (int)$_POST['answer'];
    $correctAnswer = $_SESSION['quiz_questions'][$currentQ]['correct'];
    
    $_SESSION['answers'][] = [
        'question' => $_SESSION['quiz_questions'][$currentQ]['question'],
        'user_answer' => $userAnswer,
        'correct_answer' => $correctAnswer,
        'is_correct' => ($userAnswer === $correctAnswer)
    ];
    
    if ($userAnswer === $correctAnswer) {
        $_SESSION['score']++;
    }
    
    $_SESSION['current_question']++;
}

// Kolla om quiz är klart
$quizComplete = false;
if (isset($_SESSION['current_question']) && isset($_SESSION['quiz_questions'])) {
    if ($_SESSION['current_question'] >= count($_SESSION['quiz_questions'])) {
        $quizComplete = true;
    }
}

// Spara till "databas" (fil) om quiz är klart
if ($quizComplete && !isset($_SESSION['saved'])) {
    $score = $_SESSION['score'];
    $username = $_SESSION['username'];
    $date = date('Y-m-d H:i:s');
    
    $entry = $username . '|' . $score . '|' . $date . "\n";
    file_put_contents('leaderboard.txt', $entry, FILE_APPEND);
    
    $_SESSION['saved'] = true;
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Tävling - CodeCafé 🎃</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Creepster&family=Roboto+Mono&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a0b2e 0%, #2d1b3d 50%, #1a0b2e 100%);
            color: #fff;
            min-height: 100vh;
        }

        header {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            border-bottom: 3px solid #ff6b35;
        }

        nav {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-family: 'Creepster', cursive;
            margin-right: 320px;
            font-size: 2rem;
            color: #ff6b35;
            text-shadow: 0 0 20px rgba(255, 107, 53, 0.5);
        }

        .logo-image {
            width: 70px;
            height: 70px;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: rgba(255, 107, 53, 0.2);
        }

        .nav-links a.active {
            background: #ff6b35;
            font-weight: 600;
        }

        .container {
            max-width: 800px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .quiz-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 107, 53, 0.3);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .page-title {
            font-family: 'Creepster', cursive;
            font-size: 3rem;
            color: #ff6b35;
            text-align: center;
            margin-bottom: 2rem;
            text-shadow: 0 0 30px rgba(255, 107, 53, 0.6);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #ff8c42;
            font-weight: 600;
        }

        input[type="text"] {
            width: 100%;
            padding: 1rem;
            border: 2px solid rgba(255, 107, 53, 0.5);
            border-radius: 10px;
            background: rgba(0, 0, 0, 0.3);
            color: #fff;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #ff6b35;
            box-shadow: 0 0 20px rgba(255, 107, 53, 0.3);
        }

        .btn {
            width: 100%;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            background: linear-gradient(135deg, #ff6b35 0%, #ff8c42 100%);
            color: #fff;
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.4);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 107, 53, 0.6);
        }

        .progress-bar {
            width: 100%;
            height: 10px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #ff6b35, #ff8c42);
            transition: width 0.3s ease;
        }

        .question-number {
            text-align: center;
            color: #ff8c42;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .question-text {
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: 2rem;
            text-align: center;
            line-height: 1.6;
        }

        .options {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .option {
            background: rgba(0, 0, 0, 0.3);
            border: 2px solid rgba(255, 107, 53, 0.3);
            padding: 1.5rem;
            border-radius: 15px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .option:hover {
            border-color: #ff6b35;
            background: rgba(255, 107, 53, 0.1);
            transform: translateX(10px);
        }

        .option input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .option label {
            flex: 1;
            cursor: pointer;
            margin: 0;
            color: #fff;
            font-weight: 400;
        }

        .result-card {
            text-align: center;
        }

        .score-display {
            font-size: 5rem;
            color: #ff6b35;
            font-family: 'Creepster', cursive;
            margin: 2rem 0;
            text-shadow: 0 0 40px rgba(255, 107, 53, 0.8);
        }

        .result-message {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            color: #d0d0d0;
        }

        .answer-review {
            text-align: left;
            margin: 2rem 0;
            max-height: 400px;
            overflow-y: auto;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }

        .answer-item {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 10px;
            border-left: 4px solid;
        }

        .answer-item.correct {
            background: rgba(0, 255, 0, 0.1);
            border-color: #00ff00;
        }

        .answer-item.incorrect {
            background: rgba(255, 0, 0, 0.1);
            border-color: #ff0000;
        }

        .actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .actions a, .actions button {
            flex: 1;
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid #ff6b35;
            color: #ff6b35;
        }

        .btn-secondary:hover {
            background: rgba(255, 107, 53, 0.1);
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .nav-links {
                gap: 0.5rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .quiz-card {
                padding: 1.5rem;
            }
            
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav>
        <img class="logo-image" src="image.png" alt="">
            <div class="logo">CodeCafé</div>
            <ul class="nav-links">
                <li><a href="index.php">Start</a></li>
                <li><a href="learn.php">Lär dig PHP</a></li>
                <li><a href="quiz.php" class="active">Tävling 🎯</a></li>
                <li><a href="leaderboard.php">Topplista 🏆</a></li>
                <li><a href="about.php">Om</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <?php if ($quizComplete): ?>
            <!-- Resultat -->
            <div class="quiz-card result-card">
                <h1 class="page-title">🎃 Resultat 🎃</h1>
                
                <div class="score-display">
                    <?php echo $_SESSION['score']; ?>/10
                </div>
                
                <div class="result-message">
                    <?php
                    $score = $_SESSION['score'];
                    if ($score == 10) {
                        echo "🏆 Perfekt! Du är en PHP-mästare! 🏆";
                    } elseif ($score >= 8) {
                        echo "🎉 Fantastiskt! Du har koll på PHP! 🎉";
                    } elseif ($score >= 6) {
                        echo "👍 Bra jobbat! Du är på rätt väg! 👍";
                    } elseif ($score >= 4) {
                        echo "📚 Inte illa! Öva lite mer så blir det bättre! 📚";
                    } else {
                        echo "💪 Fortsätt öva! Du klarar det! 💪";
                    }
                    ?>
                </div>

                <div class="answer-review">
                    <h3 style="color: #ff6b35; margin-bottom: 1rem;">📋 Dina svar:</h3>
                    <?php foreach ($_SESSION['answers'] as $index => $answer): ?>
                        <div class="answer-item <?php echo $answer['is_correct'] ? 'correct' : 'incorrect'; ?>">
                            <strong>Fråga <?php echo $index + 1; ?>:</strong> <?php echo $answer['question']; ?><br>
                            <?php if ($answer['is_correct']): ?>
                                ✅ <span style="color: #00ff00;">Rätt!</span>
                            <?php else: ?>
                                ❌ <span style="color: #ff6666;">Fel svar</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="actions">
                    <form method="post" style="flex: 1;">
                        <button type="submit" name="restart" class="btn">🔄 Spela igen</button>
                    </form>
                    <a href="leaderboard.php" class="btn btn-secondary">🏆 Se topplistan</a>
                </div>
            </div>

        <?php elseif (isset($_SESSION['quiz_questions'])): ?>
            <!-- Quiz pågår -->
            <?php
            $currentQ = $_SESSION['current_question'];
            $question = $_SESSION['quiz_questions'][$currentQ];
            $progress = (($currentQ) / 10) * 100;
            ?>
            
            <div class="quiz-card">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: <?php echo $progress; ?>%"></div>
                </div>
                
                <div class="question-number">
                    Fråga <?php echo $currentQ + 1; ?> av 10
                </div>
                
                <div class="question-text">
                    <?php echo $question['question']; ?>
                </div>
                
                <form method="post">
                    <div class="options">
                        <?php foreach ($question['options'] as $index => $option): ?>
                            <div class="option">
                                <input type="radio" name="answer" value="<?php echo $index; ?>" id="opt<?php echo $index; ?>" required>
                                <label for="opt<?php echo $index; ?>"><?php echo $option; ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div style="margin-top: 2rem;">
                        <button type="submit" class="btn">Nästa fråga →</button>
                    </div>
                </form>
            </div>

        <?php else: ?>
            <!-- Start-formulär -->
            <div class="quiz-card">
                <h1 class="page-title">🎯 PHP Tävling 🎯</h1>
                <p style="text-align: center; margin-bottom: 2rem; color: #d0d0d0;">
                    Testa dina PHP-kunskaper med 10 slumpmässiga frågor!<br>
                    Ditt resultat sparas på topplistan. 🏆
                </p>
                
                <form method="post">
                    <div class="form-group">
                        <label for="username">👤 Välj ett användarnamn eller alias:</label>
                        <input type="text" id="username" name="username" placeholder="T.ex. CodeNinja, PHPMaster..." required minlength="2" maxlength="30">
                    </div>
                    
                    <button type="submit" name="start_quiz" class="btn">🚀 Starta tävlingen!</button>
                </form>
                
                <div style="margin-top: 2rem; text-align: center;">
                    <p style="color: #aaa; font-size: 0.9rem;">
                        💡 Tips: Har du läst igenom "Lär dig PHP" först?<br>
                        <a href="learn.php" style="color: #ff6b35;">Repetera grunderna här!</a>
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php
    // Hantera restart
    if (isset($_POST['restart'])) {
        unset($_SESSION['quiz_questions']);
        unset($_SESSION['current_question']);
        unset($_SESSION['score']);
        unset($_SESSION['answers']);
        unset($_SESSION['saved']);
        header('Location: quiz.php');
        exit;
    }
    ?>
</body>
</html>