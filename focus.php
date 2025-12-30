<?php
include 'includes/config.php';
include 'includes/functions.php';

checkLogin();
$user_id = $_SESSION['user_id'];

$sorgu = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? AND status != 'completed' ORDER BY created_at DESC");
$sorgu->execute([$user_id]);
$tasks = $sorgu->fetchAll();

include 'includes/header.php';
?>

<div class="content-wrapper fade-in" style="height: calc(100vh - 80px); overflow: hidden; display: flex; flex-direction: column;">
    <div class="focus-container" style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center;">
        
        <div style="margin-bottom: 30px;">
            <h1 style="font-size: 32px; margin-bottom: 10px;"><?php echo __('focus_mode'); ?></h1>
            <p class="subtitle"><?php echo __('subtitle_focus'); ?></p>
        </div>

        <div class="focus-task-selector" style="margin-bottom: 30px; width: 100%; max-width: 400px;">
            <select id="taskSelect" class="form-control" style="text-align: center; font-size: 16px; padding: 12px;">
                <option value="" selected><?php echo __('select_task'); ?></option>
                <?php foreach($tasks as $t): ?>
                    <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['title']); ?></option>
                <?php endforeach; ?>
            </select>
            <div id="currentTaskDisplay" style="display: none; margin-top: 20px; font-size: 20px; font-weight: 600; color: var(--primary-color);">
            </div>
        </div>

        <div class="timer-display" style="font-size: 120px; font-weight: 800; font-family: var(--font-heading); color: var(--text-main); font-variant-numeric: tabular-nums; line-height: 1; margin-bottom: 40px; text-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            25:00
        </div>

        <div class="timer-controls" style="display: flex; gap: 20px;">
            <button id="baslatBtn" class="btn-primary" style="padding: 16px 48px; font-size: 18px; border-radius: 50px;">
                <i class="fa-solid fa-play"></i> <?php echo __('start'); ?>
            </button>
            <button id="sifirlaBtn" class="btn-secondary" style="padding: 16px 30px; font-size: 18px; border-radius: 50px;">
                <i class="fa-solid fa-rotate-right"></i>
            </button>
        </div>

        <div class="timer-modes" style="margin-top: 50px; display: flex; gap: 10px; background: white; padding: 6px; border-radius: 50px; border: 1px solid var(--border-light);">
            <button class="mode-btn active" data-sure="25" style="border: none; background: var(--primary-color); color: white; padding: 8px 20px; border-radius: 30px; font-weight: 600; cursor: pointer;"><?php echo __('pomodoro'); ?></button>
            <button class="mode-btn" data-sure="5" style="border: none; background: transparent; color: var(--text-muted); padding: 8px 20px; border-radius: 30px; font-weight: 600; cursor: pointer;"><?php echo __('short_break'); ?></button>
            <button class="mode-btn" data-sure="15" style="border: none; background: transparent; color: var(--text-muted); padding: 8px 20px; border-radius: 30px; font-weight: 600; cursor: pointer;"><?php echo __('long_break'); ?></button>
        </div>

    </div>
</div>

<script>
    var kalanSure = 25 * 60;
    var zamanlayici = null;
    var calisiyorMu = false;
    var selectedTaskId = null;

    var ekran = document.querySelector('.timer-display');
    var baslatBtn = document.getElementById('baslatBtn');
    var sifirlaBtn = document.getElementById('sifirlaBtn');
    var modButonlari = document.querySelectorAll('.mode-btn');
    var taskSelect = document.getElementById('taskSelect');
    var currentTaskDisplay = document.getElementById('currentTaskDisplay');

    taskSelect.addEventListener('change', function() {
        selectedTaskId = this.value;
        if(selectedTaskId) {
            currentTaskDisplay.innerText = this.options[this.selectedIndex].text;
            currentTaskDisplay.style.display = 'block';
            this.style.display = 'none'; 
        }
    });

    currentTaskDisplay.addEventListener('click', function() {
       if(!calisiyorMu) {
           this.style.display = 'none';
           taskSelect.style.display = 'block';
           selectedTaskId = null;
           taskSelect.value = "";
       }
    });

    function ekraniGuncelle() {
        var dakika = Math.floor(kalanSure / 60);
        var saniye = kalanSure % 60;
        var dakikaYazi = dakika < 10 ? '0' + dakika : dakika;
        var saniyeYazi = saniye < 10 ? '0' + saniye : saniye;
        ekran.textContent = dakikaYazi + ':' + saniyeYazi;
        document.title = (calisiyorMu ? "⏳ " : "") + ekran.textContent + " - <?php echo __('focus_mode'); ?>";
    }

    function baslatDurdur() {
        if (calisiyorMu) {
            clearInterval(zamanlayici);
            calisiyorMu = false;
            baslatBtn.innerHTML = '<i class="fa-solid fa-play"></i> <?php echo __('continue'); ?>';
            baslatBtn.classList.remove('active');
        } else {
            calisiyorMu = true;
            baslatBtn.innerHTML = '<i class="fa-solid fa-pause"></i> <?php echo __('pause'); ?>';
            baslatBtn.classList.add('active');
            
            zamanlayici = setInterval(function() {
                kalanSure--;
                ekraniGuncelle();
                
                if (kalanSure <= 0) {
                    odurumBitti();
                }
            }, 1000);
        }
    }

    function odurumBitti() {
        clearInterval(zamanlayici);
        calisiyorMu = false;
        baslatBtn.innerHTML = '<i class="fa-solid fa-play"></i> <?php echo __('start'); ?>';
        
        if (selectedTaskId) {
            if(confirm("<?php echo __('time_up_title'); ?>\n<?php echo __('time_up_msg'); ?>")) {
                goreviTamamla(selectedTaskId);
            }
        } else {
            alert("<?php echo __('time_up_simple'); ?>");
        }
    }

    function goreviTamamla(id) {
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "update_task_status.php", true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if(this.readyState == 4 && this.status == 200) {
                alert("Görev tamamlandı! ✅");
                window.location.reload();
            }
        };
        xhr.send("id=" + id + "&status=completed");
    }

    function sifirla() {
        clearInterval(zamanlayici);
        calisiyorMu = false;
        baslatBtn.innerHTML = '<i class="fa-solid fa-play"></i> Başlat';
        var aktifButon = document.querySelector('.mode-btn.active');
        kalanSure = parseInt(aktifButon.dataset.sure) * 60;
        ekraniGuncelle();
    }

    baslatBtn.addEventListener('click', baslatDurdur);
    sifirlaBtn.addEventListener('click', sifirla);

    modButonlari.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            modButonlari.forEach(function(b) {
                b.classList.remove('active');
                b.style.background = 'transparent';
                b.style.color = 'var(--text-muted)';
            });
            e.target.classList.add('active');
            e.target.style.background = 'var(--primary-color)';
            e.target.style.color = 'white';
            kalanSure = parseInt(e.target.dataset.sure) * 60;
            if(calisiyorMu) sifirla();
            ekraniGuncelle();
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
