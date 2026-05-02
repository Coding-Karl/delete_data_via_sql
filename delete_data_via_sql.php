<?php
include_once("sql_connect_2.php");
// SQL DELETE Befehl
$sql = "DELETE FROM testable 
        WHERE name = 'Moritz'";

// Löschen ausführen
if ($pdo->query($sql) === TRUE) {
    // Prüfen, ob wirklich ein Datensatz gelöscht wurde
    if ($pdo->affected_rows > 0) {
        echo "User 'Moritz' wurde erfolgreich gelöscht!";
    } else {
        echo "Kein User mit dem Namen 'Moritz' gefunden.";
    }
} else {
    echo "Fehler: " . $pdo->error;
}
?>