<?php
$strings = ["Bangladesh", "Laravel", "PHP", "Assignment"];

foreach ($strings as $str) {
    // Count consonants (letters that are not vowels)
    $consonantCount = preg_match_all('/[bcdfghjklmnpqrstvwxyz]/i', $str);

    // Convert to uppercase
    $uppercase = strtoupper($str);

    // Print result
    echo "Original String: $str, Consonant Count: $consonantCount, Uppercase String: $uppercase\n";
}
?>
