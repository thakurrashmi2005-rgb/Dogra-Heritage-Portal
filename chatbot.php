<?php

$message = strtolower($_POST['message']);

if (strpos($message, "bahu fort") !== false) {
    echo "Bahu Fort is a historic fort in Jammu.";
}
elseif (strpos($message, "raghunath temple") !== false) {
    echo "Raghunath Temple is a famous temple in Jammu.";
}
elseif (strpos($message, "dogri") !== false) {
    echo "Dogri is the language of Dogra peoples.";
}
elseif (strpos($message, "hello") !== false || strpos($message, "hi") !== false) {
    echo "Hello! Ask me about Dogra heritage.";
}
else {
    echo "Please ask about Dogra heritage.";
}

?>