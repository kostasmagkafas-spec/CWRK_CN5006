<?php session_start(); ?>// Ξεκινάμε session για να ελέγξουμε αν ο χρήστης είναι συνδεδεμένος ?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Of East London - Αρχική</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
</head>
<body>

    <nav>
        <div class="logo">
            <a href="index.php" style="text-decoration: none; color: white;">
                <h1 style="margin: 0; font-size: 28px; line-height: 1;">UEL</h1>
            </a>
        </div>
        <ul>
            <li><a href="index.php">Αρχική</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php">Dashboard (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
                <li><a href="actions/logout.php">Αποσύνδεση</a></li>
            <?php else: ?>
                <li><a href="login.php">Σύνδεση</a></li>
                <li><a href="register.php">Εγγραφή</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div style="max-width: 1140px; margin: 20px auto; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <img src="assets/images/campus.jpg" alt="Campus Image" style="width: 100%; height: 400px; object-fit: cover; display: block;">
    </div>

    <div class="container">
        <div>
            <h1>Καλώς ήρθατε στο Πανεπιστήμιό μας</h1>
            <p>
                Στο East London University, πιστεύουμε ότι η γνώση είναι το κλειδί για ένα καλύτερο μέλλον.
                <br> Ιδρυθέν το 1898, το ίδρυμά μας έχει εξελιχθεί σε έναν κορυφαίο εκπαιδευτικό και ερευνητικό πόλο, 
                όπου φοιτητές, καθηγητές και ερευνητές από όλο τον κόσμο συνεργάζονται για να προωθήσουν την καινοτομία, την επιστήμη και την κοινωνική πρόοδο.<br>
                Με μια πλούσια ποικιλία προγραμμάτων σπουδών σε προπτυχιακό, μεταπτυχιακό και διδακτορικό επίπεδο, προσφέρουμε υψηλής ποιότητας εκπαίδευση σε τομείς όπως οι επιστήμες, οι ανθρωπιστικές σπουδές, 
                η τεχνολογία και οι τέχνες. Οι σύγχρονες εγκαταστάσεις μας, τα προηγμένα εργαστήρια και οι διεθνείς συνεργασίες εξασφαλίζουν ότι οι απόφοιτοί μας είναι έτοιμοι να αντιμετωπίσουν τις προκλήσεις του σύγχρονου κόσμου.
                <br>Εξερευνήστε την ιστοσελίδα μας για να μάθετε περισσότερα για τα προγράμματά μας, τις δραστηριότητες, τις εισαγωγές και τις ευκαιρίες σταδιοδρομίας.
                <br>Είμαστε εδώ για να σας υποστηρίξουμε στο ταξίδι σας προς την επιτυχία!
                <br>East London University – Όπου η γνώση συναντά το μέλλον.
            </p>
        </div>
    </div>

    <div class="container">
        <section class="info">
            <h2>Σχετικά με το Campus</h2>
            <p>Το πανεπιστήμιό μας διαθέτει υπερσύγχρονες εγκαταστάσεις που περιλαμβάνουν εργαστήρια, βιβλιοθήκες και χώρους αναψυχής. Στόχος μας είναι η παροχή υψηλής ποιότητας εκπαίδευσης.</p>
        </section>

        <section class="location">
            <h2>Τοποθεσία</h2>
            <div id="map"></div>
        </section>
    </div>

    <div class="container" style="margin-bottom: 20px;">
        <p>
            <br><b>Η διεύθυνσή μας είναι:</b>
            <br>University of East London
            <br>University Way
            <br>London, E16 2RD
            <br>United Kingdom
            <br>Contact us: +44 20 8223 3000
        </p>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([51.507728, 0.065121], 13);// Δημιουργία χάρτη στο div με id "map"

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {// Προσθήκη tile layer OpenStreetMap
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        var marker = L.marker([51.507725, 0.065113]).addTo(map);// Προσθήκη marker για το κεντρικό κτίριο
        marker.bindPopup("<b>Πανεπιστήμιο</b><br>Κεντρικό Κτίριο.").openPopup();
    </script>
</body>
</html>