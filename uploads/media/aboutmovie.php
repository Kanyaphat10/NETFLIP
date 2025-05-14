<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

//Login
$host = "localhost";
$user = "user";
$password = "password";
$dbname = "Final_project";

$conn = new mysqli($host,$user,$password,$dbname);
if($conn->connect_error)
{
    die("Connection failed:". $conn->connect_error);
}

/*
Filter แทนการเลือกว่าผู้ใช้มีการเลือกFilterมั้ย
1: ไม่มีเลือกไร
2: เรียงชื่อจากA-Z
3: เรียงชื่อจากZ-A
4: search
*/
$Filter = 4;
$Filcolumn = "m.Name"; // Columns to select
$Search = "%2%"; // Text for search
//SQL query
if ($Filter == 1)
{
    $query = "
        SELECT
            s.Name AS Studio,
            m.Name AS Movie,
            l.Description AS Type,
            COUNT(e.MovieID) AS num_of_Episode,
            m.Description,
            m.ExpireDate
        FROM Movie m
        JOIN Studio s ON s.StudioID = m.StudioID
        LEFT JOIN Episode e ON m.MovieID = e.MovieID
        JOIN List l ON m.Type = l.ListID
        GROUP BY s.Name,m.Name, l.Description, m.Description, m.ExpireDate
        ";
}
elseif ($Filter == 2)
{
    $query = "
        SELECT 
            s.Name AS Studio,
            m.Name AS Movie,
            l.Description AS Type,
            COUNT(e.MovieID) AS num_of_Episode,
            m.Description,
            m.ExpireDate
        FROM Studio s JOIN Movie m ON s.StudioID = m.StudioID
        LEFT JOIN Episode e ON m.MovieID = e.MovieID
        JOIN List l ON m.Type = l.ListID
        GROUP BY s.Name,m.Name, l.Description, m.Description, m.ExpireDate
        ORDER BY $Filcolumn ASC;
        ";
}
elseif ($Filter == 3)
{
    $query = "
        SELECT 
            s.Name AS Studio,
            m.Name AS Movie,
            l.Description AS Type,
            COUNT(e.MovieID) AS num_of_Episode,
            m.Description,
            m.ExpireDate
        FROM Studio s JOIN Movie m ON s.StudioID = m.StudioID
        LEFT JOIN Episode e ON m.MovieID = e.MovieID
        JOIN List l ON m.Type = l.ListID
        GROUP BY s.Name,m.Name, l.Description, m.Description, m.ExpireDate
        ORDER BY $Filcolumn DESC;
        ";
}
elseif ($Filter == 4)
{
    $query = "
        SELECT
            s.Name AS Studio,
            m.Name AS Movie,
            l.Description AS Type,
            COUNT(e.MovieID) AS num_of_Episode,
            m.Description,
            m.ExpireDate
        FROM Movie m
        JOIN Studio s ON s.StudioID = m.StudioID
        LEFT JOIN Episode e ON m.MovieID = e.MovieID
        JOIN List l ON m.Type = l.ListID
        WHERE $Filcolumn LIKE '$Search'
        GROUP BY s.Name,m.Name, l.Description, m.Description, m.ExpireDate;
    ";
}
$result = $conn->query($query);

if ($result && $result->num_rows > 0)
{
    //Get table column names
    echo "<table border='1x' cellpadding='8' cellspacing='0'><tr>";
    while ($column = $result->fetch_field())
    {
        echo "<th>{$column->name}</th>";
    }
    echo "</tr>";
    while ($row = $result->fetch_assoc())
    {
        echo "<tr>";
        foreach ($row as $value)
        {
            echo "<td>$value</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}
else
{
    echo "Not found table";
}
?>