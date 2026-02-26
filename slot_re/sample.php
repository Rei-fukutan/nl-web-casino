<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/slot_staging.css">
    <title>Sample</title>
</head>
<body id="body">

<button id="LostBtn">PUSH</button>

</body>
</html>

<script>
const LostBtn = document.getElementById('LostBtn');
const body = document.getElementById('body');

LostBtn.addEventListener('click', () => {
  body.classList.toggle('c');
  LostBtn.classList.toggle('hidden');

  window.setTimeout(timer3, 1000);
    function timer3(){
        body.classList.toggle('b');
    }

  window.setTimeout(dispMsg, 2000);
    function dispMsg(){
        window.location.href = url.value;
    }
});
</script>