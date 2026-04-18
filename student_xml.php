<!--create-->
<?php
$xml = new DOMDocument("1.0", "UTF-8");
$xml->formatOutput = true;

$students = $xml->createElement("students");

// Student 1
$s1 = $xml->createElement("student");
$s1->appendChild($xml->createElement("rollno", "1"));
$s1->appendChild($xml->createElement("name", "Rahul"));
$s1->appendChild($xml->createElement("address", "Mumbai"));
$s1->appendChild($xml->createElement("college", "ABC College"));
$s1->appendChild($xml->createElement("course", "BSc IT"));
$students->appendChild($s1);

// Student 2
$s2 = $xml->createElement("student");
$s2->appendChild($xml->createElement("rollno", "2"));
$s2->appendChild($xml->createElement("name", "Sneha"));
$s2->appendChild($xml->createElement("address", "Pune"));
$s2->appendChild($xml->createElement("college", "XYZ College"));
$s2->appendChild($xml->createElement("course", "BCom"));
$students->appendChild($s2);

// Student 3
$s3 = $xml->createElement("student");
$s3->appendChild($xml->createElement("rollno", "3"));
$s3->appendChild($xml->createElement("name", "Amit"));
$s3->appendChild($xml->createElement("address", "Nashik"));
$s3->appendChild($xml->createElement("college", "ABC College"));
$s3->appendChild($xml->createElement("course", "BSc IT"));
$students->appendChild($s3);

// Student 4
$s4 = $xml->createElement("student");
$s4->appendChild($xml->createElement("rollno", "4"));
$s4->appendChild($xml->createElement("name", "Pooja"));
$s4->appendChild($xml->createElement("address", "Thane"));
$s4->appendChild($xml->createElement("college", "LMN College"));
$s4->appendChild($xml->createElement("course", "BCA"));
$students->appendChild($s4);

// Student 5
$s5 = $xml->createElement("student");
$s5->appendChild($xml->createElement("rollno", "5"));
$s5->appendChild($xml->createElement("name", "Neha"));
$s5->appendChild($xml->createElement("address", "Mumbai"));
$s5->appendChild($xml->createElement("college", "XYZ College"));
$s5->appendChild($xml->createElement("course", "BSc IT"));
$students->appendChild($s5);

$xml->appendChild($students);
$xml->save("student.xml");

echo "student.xml file created successfully!";
?>

<!--Display-->
<?php
$course = $_POST['course'];

$xml = simplexml_load_file("student.xml");

echo "<h2>Student Details</h2>";
echo "<table border='1'>
<tr>
<th>Roll No</th>
<th>Name</th>
<th>Address</th>
<th>College</th>
<th>Course</th>
</tr>";

foreach ($xml->student as $s) {
    if ($s->course == $course) {
        echo "<tr>
                <td>$s->rollno</td>
                <td>$s->name</td>
                <td>$s->address</td>
                <td>$s->college</td>
                <td>$s->course</td>
              </tr>";
    }
}

echo "</table>";
?>

<!--html-->
<!DOCTYPE html>
<html>
<head>
<title>Search Students</title>
</head>
<body>

<h2>Enter Course</h2>

<form method="post" action="display.php">
    Course: <input type="text" name="course">
    <input type="submit" value="Show Students">
</form>

</body>
</html>
