<?php
include 'includes/config.php';
include 'includes/functions.php';

checkLogin();
$user_id = $_SESSION['user_id'];

$sorgu = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY priority = 'High' DESC, created_at DESC");
$sorgu->execute([$user_id]);
$all_tasks = $sorgu->fetchAll();


if (isset($_GET['delete'])) {
    $silinecek_id = $_GET['delete'];
    $sorgu = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $sorgu->execute([$silinecek_id, $user_id]);
    header("Location: board.php");
    exit();
}


$todo_tasks = [];
$inprogress_tasks = [];
$done_tasks = [];

foreach($all_tasks as $task) {
    if($task['status'] == 'pending') $todo_tasks[] = $task;
    elseif($task['status'] == 'in_progress') $inprogress_tasks[] = $task;
    elseif($task['status'] == 'completed') $done_tasks[] = $task;
}

include 'includes/header.php';
?>

<div class="content-wrapper fade-in" style="overflow: hidden;">
    <div class="page-header">
        <div>
            <h1><?php echo __('board_title'); ?></h1>
            <p class="subtitle"><?php echo __('subtitle_board'); ?></p>
        </div>

    </div>

    <div class="task-board">
        <div class="board-column" id="pending" ondrop="drop(event)" ondragover="allowDrop(event)">
            <div class="column-header header-todo">
                <span><?php echo __('todo'); ?></span>
                <span class="count-badge"><?php echo count($todo_tasks); ?></span>
            </div>
            <div class="column-content">
                <?php foreach($todo_tasks as $task): ?>
                    <?php include 'includes/board_card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="board-column" id="in_progress" ondrop="drop(event)" ondragover="allowDrop(event)">
            <div class="column-header header-progress">
                <span><?php echo __('in_progress'); ?></span>
                <span class="count-badge"><?php echo count($inprogress_tasks); ?></span>
            </div>
            <div class="column-content">
                <?php foreach($inprogress_tasks as $task): ?>
                    <?php include 'includes/board_card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="board-column" id="completed" ondrop="drop(event)" ondragover="allowDrop(event)">
            <div class="column-header header-done">
                <span><?php echo __('done'); ?></span>
                <span class="count-badge"><?php echo count($done_tasks); ?></span>
            </div>
            <div class="column-content">
                <?php foreach($done_tasks as $task): ?>
                    <?php include 'includes/board_card.php'; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>



<script>


function allowDrop(ev) {

    ev.preventDefault();
}

function drag(ev) {
    ev.dataTransfer.setData("text", ev.target.id);
}

function drop(ev) {
    ev.preventDefault();
    var data = ev.dataTransfer.getData("text");
    var card = document.getElementById(data);
    
    var column = ev.target.closest('.board-column');
    var columnContent = column.querySelector('.column-content');
    
    columnContent.appendChild(card);
    
    updateCounts();

    var taskId = data.replace('task-', '');
    var newStatus = column.id;

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "update_task_status.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("id=" + taskId + "&status=" + newStatus);
}

function updateCounts() {
    document.querySelectorAll('.board-column').forEach(col => {
        var count = col.querySelectorAll('.task-card').length;
        col.querySelector('.count-badge').innerText = count;
    });
}
</script>

<?php include 'includes/footer.php'; ?>
