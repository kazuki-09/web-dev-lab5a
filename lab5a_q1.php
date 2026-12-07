<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php 
        $name = "Muhammad Hazim Fahim Bin Ariffin";
        $matric = "CI250044"; 
        $course = "Bachelor of Computer Science(Web Technology) with Honours"; 
        $year = "Year 2"; 
        $address = "6458, Jalan Melati 10,Indahpura,Kulai,Johor"; 
    ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <td>Name</td>
            <td><?php echo $name; ?></td> 
        </tr>
        <tr>
            <td>Matric Number</td>
            <td><?php echo $matric; ?></td> 
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo $course; ?></td> 
        </tr>
        <tr>
            <td>Year of Study</td>
            <td><?php echo $year; ?></td> 
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo $address; ?></td> 
        </tr>
    </table>
</body>
</html>