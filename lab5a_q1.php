<!DOCTYPE html>
<html lang="en">
<head>
    <title><b>Lab 5a Q1</b></title>
</head>


<body>
    <?php 
        $name = "Omar Al-Ashbi"; 
        $matric_number = "BI230069"; 
        $course = "WEB"; 
        $year_of_study = "Second year "; 
        $address = "UTHM";
    ?>



    <table>
        <tr>
            <td>Name</td>
            <td><?php echo "$name"; ?></td> 
        </tr>
        <tr>
    <td>Matric number</td>
    <td><?php echo $matric_number; ?></td>
  </tr>
  <tr>
    <td>Course</td>
    <td><?php echo $course; ?></td>
  </tr>
  <tr>
    <td>Year of study</td>
    <td><?php echo $year_of_study; ?></td>
  </tr>
  <tr>
    <td>Address</td>
    <td><?php echo $address; ?></td>
  </tr>
    </table>
    
</body>
</html>

