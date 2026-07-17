<?php
if (isset($_POST["name"])) {

    $server = "localhost";
    $username = "root";
    $password = "";
    $database = "travel_trip";

    $connection = mysqli_connect($server, $username, $password, $database);

    if (!$connection) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name = $_POST["name"];
        $rollno = $_POST["rollno"];
        $batch_year = $_POST["batch_year"];
        $branch_name = $_POST["branch_name"];
        $gender = $_POST["gender"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];

        $sql = "INSERT INTO trip
    (name, rollno, batch_year, branch_name, gender, email, phone, created_at)
    VALUES
    (
    '$name',
    '$rollno',
    '$batch_year',
    '$branch_name',
    '$gender',
    '$email',
    '$phone',
    NOW()
    )";

        // echo $sql;

        // Next step:
        // mysqli_query($connection, $sql);

        if ($connection->query($sql) == true) {
            echo "data inserted successfully!";
        } else {
            echo "error" . $sql . "<br>" . $connection->error;
        }
        $connection->close();
    }

}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Travel | Goa Trip</title>
    <link rel="stylesheet" href="output.css" />
</head>

<body>
    <div class="min-h-screen bg-slate-900">
        <div class="text-white flex justify-center text-center items-center flex-col">
            <h2 class="pt-10 text-6xl">Welcome to NIT Hamirpur | Goa Trip</h2>
            <p class="pt-6 ml-15 mr-16">
                Lorem ipsum, dolor sit amet consectetur adipisicing elit. Autem,
                quibusdam. Tempora hic voluptate quae doloremque nisi veniam eveniet
                tempore, recusandae minima ratione, qui voluptas quasi obcaecati enim,
                veritatis ullam deserunt dolorem sed dolorum non?
            </p>
        </div>
        <div class="text-white flex justify-center items-center flex-col">
            <h2 class="pt-10 pb-10 text-3xl">
                Please Filled this Form | to make your confirmation
            </h2>
            <form action="index.php" method="post" class="flex flex-col">
                <input class="w-200 h-10 px-10 border border-white rounded-2xl text-white mb-10" type="text"
                    placeholder="Enter Your Name" name="name" />
                <input class="w-200 h-10 px-10 border border-white rounded-2xl text-white mb-10" type="text"
                    placeholder="Enter Your Roll No" name="rollno" />
                <input class="w-200 h-10 px-10 border border-white rounded-2xl text-white mb-10" type="text"
                    placeholder="Enter Your Batch Year" name="batch_year" />
                <input class="w-200 h-10 px-10 border border-white rounded-2xl text-white mb-10" type="text"
                    placeholder="Enter Your Branch Name" name="branch_name" />
                <input class="w-200 h-10 px-10 border border-white rounded-2xl text-white mb-10" type="text"
                    placeholder="Enter Your Gender" name="gender" />
                <input class="w-200 h-10 px-10 border border-white rounded-2xl text-white mb-10" type="text"
                    placeholder="Enter Your Email" name="email" />
                <input class="w-200 h-10 px-10 border border-white rounded-2xl text-white mb-10" type="number"
                    placeholder="Enter Your Phone" name="phone" />
                <button class="bg-slate-700 text-white border border-white rounded-2xl mb-10 px-10 py-3">
                    Submit
                </button>
            </form>
        </div>
    </div>
</body>

</html>