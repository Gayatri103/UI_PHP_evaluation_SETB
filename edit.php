

<?php
session_start();

// Check login
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

include 'dbcon.php';

// Get station ID
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int) $_GET['id'];

$message = "";

// Fetch existing record
$sql= $conn->prepare(
    "SELECT * FROM charging_stations WHERE id = ?"
);

$sql->bind_param("i", $id);
$sql->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

$row = $result->fetch_assoc();
$sql->close();

// Update record
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $station_name = trim($_POST['station_name']);
    $station_location = trim($_POST['station_location']);
    $city = trim($_POST['city']);
    $connector_type = trim($_POST['connector_type']);
    $charging_power = $_POST['charging_power'];
    $station_status = trim($_POST['station_status']);
    $technician_name = trim($_POST['technician_name']);
    $technician_email = trim($_POST['technician_email']);
    $last_inspection_date = $_POST['last_inspection_date'];

    $update = $conn->prepare(
        "UPDATE charging_stations SET
        station_name = ?,
        station_location = ?,
        city = ?,
        connector_type = ?,
        charging_power = ?,
        station_status = ?,
        technician_name = ?,
        technician_email = ?,
        last_inspection_date = ?
        WHERE id = ?"
    );

    $update->bind_param(
        "ssssdssssi",
        $station_name,
        $station_location,
        $city,
        $connector_type,
        $charging_power,
        $station_status,
        $technician_name,
        $technician_email,
        $last_inspection_date,
        $id
    );

    if ($update->execute()) {

        $update->close();

        header("Location: dashboard.php");
        exit();

    } else {

        $message = "Unable to update record.";

    }

    $update->close();

    // Keep entered values on the form
    $row['station_name'] = $station_name;
    $row['station_location'] = $station_location;
    $row['city'] = $city;
    $row['connector_type'] = $connector_type;
    $row['charging_power'] = $charging_power;
    $row['station_status'] = $station_status;
    $row['technician_name'] = $technician_name;
    $row['technician_email'] = $technician_email;
    $row['last_inspection_date'] = $last_inspection_date;

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Charging Station | ChargePoint</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {
            background: #f1f7f4;
            font-family: Arial, sans-serif;
        }

        .form-card {
            max-width: 850px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.10);
        }

        h2 {
            color: #198754;
            font-weight: bold;
        }

        .form-control {
            padding: 11px;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="form-card">

        <h2 class="text-center mb-2">Edit Charging Station</h2>

        <p class="text-center text-muted mb-4">
            Update existing station details
        </p>

        <?php if ($message != "") { ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Station Name</label>
                    <input type="text" name="station_name"
                        class="form-control"
                        value="<?php echo htmlspecialchars($row['station_name']); ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Station Location</label>
                    <input type="text" name="station_location"
                        class="form-control"
                        value="<?php echo htmlspecialchars($row['station_location']); ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">City</label>
                    <input type="text" name="city"
                        class="form-control"
                        value="<?php echo htmlspecialchars($row['city']); ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Connector Type</label>
                    <input type="text" name="connector_type"
                        class="form-control"
                        value="<?php echo htmlspecialchars($row['connector_type']); ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Charging Power (kW)</label>
                    <input type="number" step="0.01" min="0"
                        name="charging_power"
                        class="form-control"
                        value="<?php echo htmlspecialchars($row['charging_power']); ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Station Status</label>
                    <input type="text" name="station_status"
                        class="form-control"
                        value="<?php echo htmlspecialchars($row['station_status']); ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Technician Name</label>
                    <input type="text" name="technician_name"
                        class="form-control"
                        value="<?php echo htmlspecialchars($row['technician_name']); ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Technician Email</label>
                    <input type="email" name="technician_email"
                        class="form-control"
                        value="<?php echo htmlspecialchars($row['technician_email']); ?>"
                        required>
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Last Inspection Date</label>
                    <input type="date" name="last_inspection_date"
                        class="form-control"
                        value="<?php echo htmlspecialchars($row['last_inspection_date']); ?>"
                        required>
                </div>

            </div>

            <button type="submit" class="btn btn-success w-100">
                Save Changes
            </button>

            <a href="dashboard.php"
                class="btn btn-secondary w-100 mt-2">
                Cancel
            </a>

        </form>

    </div>

</div>

</body>
</html>
