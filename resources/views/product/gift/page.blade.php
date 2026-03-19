@extends('layouts.main2')

@section('title', 'หน้าของขวัญ')

@section('content')

    <h1>gift</h1>

<?php
    $name = "Sombat";
    $age = 20;
    echo "ชื่อ : $name อายุ : $age";
?>
<br>
<?= "อายุ :" . $age ?>
<br>
{{ "GPA :" .$gpa }}
@endsection