<?php include '../../engine/sql.php'; ?>

<?php
$currentDirName = basename(__DIR__);

// ---------------- DELETE ENTRY ----------------
if (isset($_GET['Delete'], $_GET['ID'])) {

    $id = (int)$_GET['ID'];

    if ($id > 0) {
        try {

            if (!isset($conn)) {
                throw new Exception("Database connection not defined.");
            }

            $stmt = $conn->prepare("DELETE FROM cms_hr_consultations WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);

            header("Location: " . $currentDirName . "View.php?deleted=1");
            exit;
        } catch (Exception $e) {
            $errorMessage = "⚠️ Error deleting entry: " . $e->getMessage();
        }
    }
}

// Success message
if (isset($_GET['deleted'])) {
    $successMessage = "✅ Consultation deleted successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>HR Consultations Calendar</title>

<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css" rel="stylesheet">

<style>
<?php include '../../css/style.css'; ?>

/* --- HR Calendar Styles --- */
.hrcal-wrapper {
    max-width: 900px;
    margin: 20px auto;
    padding: 10px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    min-height: 600px; /* VAŽNO: da FullCalendar grid uvek ima prostor */
}

.hrcal-event { border-radius:4px !important; font-size:0.9em !important; color:#fff !important; }
.hrcal-pending { background-color:#f0ad4e !important; }
.hrcal-approved { background-color:#5cb85c !important; }
.hrcal-rejected { background-color:#d9534f !important; }

/* Mobile overrides */
@media screen and (max-width:768px) {
    .hrcal-wrapper { padding:10px !important; margin:10px auto; min-height:500px; }
    .hrcal-wrapper #hrcal-calendar { width:100% !important; }
    .hrcal-wrapper .fc-event { font-size:1em !important; padding:6px 8px !important; }
    .hrcal-wrapper .fc-header-toolbar { flex-wrap:wrap !important; }
    .hrcal-wrapper .fc-toolbar-title { font-size:1.1em !important; margin-bottom:5px !important; }
    .hrcal-wrapper .fc-button { font-size:0.85em !important; margin:2px !important; padding:2px 5px !important; }
    .hrcal-wrapper .fc-event .fc-event-title { white-space:normal !important; }
}
.hrcal-wrapper {
    flex: 1;               /* raste unutar flex body */
    min-height: 400px;     /* minimalna visina kalendara */
    max-width: 900px;
    margin: 20px auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    padding: 10px 20px;
}

.hrcal-wrapper #hrcal-calendar {
    width: 100% !important;
    min-height: 400px;     /* FullCalendar računa grid */
}
</style>
</head>

<body>

<?php include '../../inc/sidebar.php'; ?>
<main>
<?php include '../../inc/header.php'; ?>

<?php if (!empty($successMessage)): ?>
    <?= '<script> console.log("' . htmlspecialchars($successMessage) . '")</script>' ?>
<?php endif; ?>

<div class="hrcal-wrapper">
    <h2 style="text-align:center;">HR Consultations Calendar</h2>
    <div id="hrcal-calendar"></div>
</div>

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    var events = [
        <?php
        try {
            if (!isset($conn)) throw new Exception("Database connection not defined.");

            $stmt = $conn->query("SELECT id, full_name, email, phone, preferred_date, preferred_time, status FROM cms_hr_consultations");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $total = count($rows);
            $i = 0;
            foreach ($rows as $row) {
                $timeParts = explode(':', $row['preferred_time']);
                $hours = str_pad($timeParts[0], 2, '0', STR_PAD_LEFT);
                $minutes = str_pad($timeParts[1] ?? '00', 2, '0', STR_PAD_LEFT);
                $start = $row['preferred_date'] . 'T' . $hours . ':' . $minutes;

                $title = htmlspecialchars($row['full_name'] . ' (' . ucfirst($row['status']) . ')', ENT_QUOTES);
                $className = 'hrcal-' . strtolower($row['status']);

                echo "{ id: {$row['id']}, title: '{$title}', start: '{$start}', className: '{$className}', extendedProps: {email: '{$row['email']}', phone: '{$row['phone']}', date: '{$row['preferred_date']}', time: '{$row['preferred_time']}' } }";
                if (++$i < $total) echo ",";
            }
        } catch (Exception $e) {
            echo "// Error fetching events: " . $e->getMessage();
        }
        ?>
    ];

    var calendarEl = document.getElementById('hrcal-calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: events,
        height: '100%',
        contentHeight: 'auto',
        windowResize: function(view) {
            // automatski prilagodjava event font i wrapper padding na mobilnom
            if (window.innerWidth <= 768) {
                calendarEl.style.padding = "5px";
                calendarEl.style.margin = "5px";
                calendarEl.querySelectorAll('.fc-event').forEach(function(ev){
                    ev.style.fontSize = "1em";
                    ev.style.padding = "6px 8px";
                });
            } else {
                calendarEl.style.padding = "";
                calendarEl.style.margin = "";
                calendarEl.querySelectorAll('.fc-event').forEach(function(ev){
                    ev.style.fontSize = "0.9em";
                    ev.style.padding = "4px 6px";
                });
            }
        },
        eventClick: function(info) {
            var e = info.event.extendedProps;
            alert(info.event.title + "\nEmail: " + e.email + "\nPhone: " + e.phone+ "\nDate-time: " + e.date + ' ' +e.time);
        }
    });

    calendar.render();
});
</script>

</main>
<script>
<?php include "../../script/custom.js"; ?>
</script>
</body>
</html>