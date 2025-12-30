<?php
include 'includes/config.php';
include 'includes/functions.php';

checkLogin();
loadUserConfig($conn);

$user_id = $_SESSION['user_id'];

$sorgu = $conn->prepare("SELECT * FROM notes WHERE user_id = ? ORDER BY created_at DESC");
$sorgu->execute([$user_id]);
$notes = $sorgu->fetchAll();

include 'includes/header.php';
?>

<div class="content-wrapper fade-in">
    <div class="page-header">
        <div>
            <h1><?php echo __('quick_notes'); ?></h1>
            <p class="subtitle"><?php echo __('subtitle_notes'); ?></p>
        </div>
        <div class="header-actions">
           <button class="btn-primary" onclick="addNote()"><i class="fa-solid fa-plus"></i> <?php echo __('add_note'); ?></button>
        </div>
    </div>

    <div class="notes-grid">
        <?php foreach($notes as $note): ?>
            <div class="note-card" style="background-color: <?php echo $note['color']; ?>;" id="note-<?php echo $note['id']; ?>">
                <div class="note-actions">
                    <button onclick="deleteNote(<?php echo $note['id']; ?>)" class="note-btn"><i class="fa-solid fa-times"></i></button>
                </div>
                <textarea onblur="saveNote(<?php echo $note['id']; ?>, this.value)" placeholder="<?php echo __('type_note'); ?>"><?php echo htmlspecialchars($note['content']); ?></textarea>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.notes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    padding-bottom: 40px;
}
.note-card {
    border-radius: 12px;
    padding: 20px;
    min-height: 250px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    position: relative;
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex;
    flex-direction: column;
    animation: float 0.5s ease-out;
}
.note-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.1);
    z-index: 10;
}
.note-card textarea {
    width: 100%;
    height: 100%;
    background: transparent;
    border: none;
    resize: none;
    outline: none;
    font-family: 'Patrick Hand', cursive;
    font-size: 22px;
    font-weight: 600;
    font-style: italic;
    line-height: 1.5;
    color: #000000 !important;
    flex: 1;
}
.note-card textarea::placeholder {
    color: rgba(0, 0, 0, 0.6) !important;
}

body.dark-theme .note-card textarea {
    color: #000000 !important;
}
.note-actions {
    position: absolute;
    top: 10px;
    right: 10px;
    opacity: 0;
    transition: opacity 0.2s;
}
.note-card:hover .note-actions {
    opacity: 1;
}
.note-btn {
    background: rgba(255, 255, 255, 0.5);
    border: none;
    cursor: pointer;
    border-radius: 50%;
    width: 28px;
    height: 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #4b5563;
    transition: all 0.2s;
}
.note-btn:hover {
    background: #ef4444;
    color: white;
}
body.dark-theme .note-card textarea {
    color: #000000;
}
</style>

<script>
function addNote() {
    var colors = [
        '#fff7ed', 
        '#fef2f2', 
        '#fdf4ff', 
        '#fff1f2', 
        '#eff6ff', 
        '#f0f9ff', 
        '#ecfeff', 
        '#f0fdf4', 
        '#f7fee7', 
        '#fffbeb', 
        '#fefce8', 
        '#e0e7ff', 
        '#dbeafe', 
        '#dcfce7', 
        '#fae8ff', 
        '#ffe4e6'  
    ];
    var randomColor = colors[Math.floor(Math.random() * colors.length)];
    
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "save_note.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function() {
        if(this.readyState == 4 && this.status == 200) {
            window.location.reload();
        }
    };
    xhr.send("action=create&color=" + encodeURIComponent(randomColor));
}

function saveNote(id, content) {
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "save_note.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("action=update&id=" + id + "&content=" + encodeURIComponent(content));
}

function deleteNote(id) {
    if(confirm("<?php echo __('delete_confirm'); ?>")) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "save_note.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if(this.readyState == 4 && this.status == 200) {
                var el = document.getElementById('note-' + id);
                el.style.transform = 'scale(0)';
                setTimeout(function(){ el.remove(); }, 200);
            }
        };
        xhr.send("action=delete&id=" + id);
    }
}
</script>

<?php include 'includes/footer.php'; ?>
