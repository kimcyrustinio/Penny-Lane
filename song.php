<?php

$title = "Penny Lane";
$artist = "The Beatles";
$mood = "Nostalgic";

// Arrays
$nouns = ["Penny Lane","barber","photographs","head","pleasure","people","corner","banker","motorcar","children","back","mac","rain","ears","eyes","skies","fireman","hourglass","pocket","portrait","Queen","fire engine","machine","fish","finger pies","summer","shelter","middle","roundabout","nurse","poppies","tray","play","customer","trim"];
$verbs = ["is","showing","had","know","come","go","stop","say","is","laugh","wears","sit","is","likes","keep","clean","is","feels","is","shaves","see","sitting","waiting","rushes","sit"];
$adjectives = ["every","little","pouring","strange","blue","suburban","clean","pretty","another","blue","suburban"];

// Numeric Variables
$verseCount = "3";
$repeatChorus = "3";


$verse1 = [
    "In Penny Lane, there is a barber showing photographs",
    "Of every head he's had the pleasure to know",
    "And all the people that come and go",
    "Stop and say hello",
    "",
    "On the corner is a banker with a motorcar",
    "And little children laugh at him behind his back",
    "And the banker never wears a mac in the pouring rain",
    "Very strange"
];
$chorus = [
    "Penny Lane is in my ears and in my eyes",
    "Wet beneath the blue suburban skies",
    "I sit and meanwhile back in"
];
$verse2 = [
    "Penny Lane, there is a fireman with an hourglass",
    "And in his pocket is a portrait of the Queen",
    "He likes to keep his fire engine clean",
    "It's a clean machine"
];
$chorus2 = [
    "Penny Lane, is in my ears and in my eyes",
    "A four of fish and finger pies",
    "In summer, meanwhile back"
];
$verse3 = [
    "Behind the shelter in the middle of a roundabout",
    "A pretty nurse is selling poppies from a tray",
    "And though she feels as if she's in a play",
    "She is anyway",
    "",
    "Penny Lane, the barber shaves another customer",
    "We see the banker sitting waiting for a trim",
    "And then, the fireman rushes in from the pouring rain",
    "Very strange"
];
$chorus3 = [
    "Penny Lane is in my ears and in my eyes",
    "There beneath the blue suburban skies",
    "I sit and meanwhile back",
    "Penny Lane is in my ears and in my eyes",
    "There beneath the blue suburban skies",
    "Penny Lane"
];


echo "<body style='margin:0; padding:30px; background:#FFF7D6; font-family:Georgia, serif; color:#1C1C1C;'>";

// Operator 1
$fullTitle = $title . " by " . $artist;
echo "<h1 style='font-size:42px; color:#C0392B; text-shadow:2px 2px 0px #F4D03F; margin-bottom:5px;'>" . $fullTitle . "</h1>";
echo "<p style='font-size:18px; color:#1C1C1C; font-style:italic; margin-top:0;'>Mood: " . $mood . "</p>";

// Operator 2
$totalVerses = $verseCount + 0;
$totalSections = $verseCount + $repeatChorus;
echo "<p style='font-size:18px;'>Total sections (verses + choruses): 
      <span style='background:#F4D03F; padding:3px 8px; border-radius:4px;'>" . $totalSections . "</span></p>";

// Type Juggling
echo "<h2 style='color:#C0392B; margin-top:40px; border-bottom:3px solid #F4D03F; padding-bottom:5px;'>Type Juggling Examples:</h2>";
$result1 = $verseCount + 2; // "3" becomes 3, then 3 + 2 = 5
echo "<p style='font-size:17px;'>String '3' + 2 = 
      <span style='color:#C0392B; font-weight:bold;'>" . $result1 . "</span></p>";

$isClassic = true;
$result2 = $isClassic + 10; // true becomes 1, then 1 + 10 = 11
echo "<p style='font-size:17px;'>Boolean true + 10 = 
      <span style='color:#C0392B; font-weight:bold;'>" . $result2 . "</span></p>";

// Full Lyrics
echo "<h2 style='color:#C0392B; text-align:center; font-size:32px;'>Complete Lyrics</h2>";
// Verse 1
echo "<h3 style='color:#C0392B; margin-top:30px; background:#F4D03F; padding:6px 10px; font-size:24px;'>Verse 1:</h3>";
foreach($verse1 as $line) {
    echo "<p style='margin:2px 0; font-size:18px; font-family:Georgia, serif;'>" . $line . "</p>";
}


// Chorus
echo "<h3 style='color:#C0392B; margin-top:30px; background:#F4D03F; padding:6px 10px; font-size:24px;'>Chorus:</h3>";
foreach($chorus as $line) {
    echo "<p style='margin:2px 0; font-size:18px; font-family:Georgia, serif;'>" . $line . "</p>";
}

// Verse 2
echo "<h3 style='color:#C0392B; margin-top:30px; background:#F4D03F; padding:6px 10px; font-size:24px;'>Verse 2:</h3>";
foreach($verse2 as $line) {
    echo "<p style='margin:2px 0; font-size:18px; font-family:Georgia, serif;'>" . $line . "</p>";
}

// Chorus 2
echo "<h3 style='color:#C0392B; margin-top:30px; background:#F4D03F; padding:6px 10px; font-size:24px;'>Chorus:</h3>";
foreach($chorus2 as $line) {
    echo "<p style='margin:2px 0; font-size:18px; font-family:Georgia, serif;'>" . $line . "</p>";
}

// Verse 3
echo "<h3 style='color:#C0392B; margin-top:30px; background:#F4D03F; padding:6px 10px; font-size:24px;'>Verse 3:</h3>";
foreach($verse3 as $line) {
    echo "<p style='margin:2px 0; font-size:18px; font-family:Georgia, serif;'>" . $line . "</p>";
}

// Final Chorus
echo "<h3 style='color:#C0392B; margin-top:30px; background:#F4D03F; padding:6px 10px; font-size:24px;'>Final Chorus:</h3>";
foreach($chorus3 as $line) {
    echo "<p style='margin:2px 0; font-size:18px; font-family:Georgia, serif;'>" . $line . "</p>";
}



