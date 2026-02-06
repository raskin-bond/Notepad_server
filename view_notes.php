<?php
$pdo = new PDO(
  "mysql:host=127.0.0.1;dbname=testdb;charset=utf8mb4",
  "admin",
  "RaSk#5170",
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$notes = $pdo->query(
  "SELECT * FROM notes WHERE deleted = 0 ORDER BY created_at DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Notes</title>

<style>
/* ========= GLOBAL ========= */
body {
  margin: 0;
  font-family: system-ui, -apple-system, BlinkMacSystemFont;
  background:
    linear-gradient(rgba(0,0,0,.08), rgba(0,0,0,.08)),
    url("bg.jpg") center / cover fixed;
}

/* ========= TOP ========= */
.top-bar {
  padding: 12px 16px;
}

/* ========= SEARCH ========= */
.search-wrapper {
  display: flex;
  justify-content: center;
  padding-bottom: 10px;
}

.search-wrapper input {
  width: 100%;
  max-width: 420px;     /* 🔽 reduced width */
  padding: 10px 14px;   /* 🔽 reduced height */
  border-radius: 999px;
  border: none;
  font-size: 15px;
  box-shadow: 0 4px 10px rgba(0,0,0,.15);
}

/* ========= GRID ========= */
.grid {
  column-width: 320px;  /* 🔼 bigger cards */
  column-gap: 16px;
  padding: 16px;
}

/* ========= NOTE CARD ========= */
.note {
  break-inside: avoid;
  padding: 18px;        /* 🔼 more breathing room */
  border-radius: 18px;
  margin-bottom: 16px;
  box-shadow: 0 10px 26px rgba(0,0,0,.22);
  transition: transform .2s ease, opacity .2s ease;
}

.note:hover {
  transform: translateY(-3px);
}

/* ========= COLORS ========= */
.yellow { background: #fff8b8; }
.blue   { background: #dbeafe; }
.green  { background: #dcfce7; }
.pink   { background: #ffe4e6; }

/* ========= CONTENT ========= */
.title {
  font-weight: 600;
  font-size: 16px;
  margin-bottom: 8px;
}

[contenteditable] {
  outline: none;
}

/* ========= COLLAPSIBLE CONTENT ========= */
.note-content {
  max-height: 140px;    /* 🔼 slightly taller */
  overflow: hidden;
  line-height: 1.45;
  transition: max-height .25s ease;
}

.note-content.expanded {
  max-height: 1200px;
}

.toggle {
  margin-top: 8px;
  font-size: 13px;
  color: #1a73e8;
  cursor: pointer;
  user-select: none;
}

/* ========= LABELS ========= */
.labels {
  margin-top: 10px;
}

.label {
  display: inline-block;
  padding: 4px 12px;
  font-size: 12px;
  border-radius: 999px;
  background: rgba(0,0,0,.12);
  margin: 4px 6px 0 0;
}
.btn-new-note {
    display: inline-block;
    padding: 10px 10px;      /* medium size */
    font-size: 14px;
    border-radius: 6px;
    background: #28a745;    /* green */
    color: #fff;
    text-decoration: none;
    font-weight: 500;

    position: fixed;
    bottom: 20px;
    right: 20px;            /* change to left if needed */

    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

.btn-new-note:hover {
    background: #218838;
}

</style>
</head>

<body>

<div class="top-bar">
  <a href="index.html" class="btn-new-note">➕ Add Note</a>
</div>

<div class="search-wrapper">
  <input id="search" placeholder="Search notes…">
</div>

<div class="grid">
<?php foreach ($notes as $n): ?>
  <div class="note <?= htmlspecialchars($n['color']) ?>" data-id="<?= $n['id'] ?>">

    <div class="title"
         contenteditable="true"
         onblur="saveEdit(this,'title')">
      <?= htmlspecialchars($n['title']) ?>
    </div>

    <div class="note-content"
         contenteditable="true"
         onblur="saveEdit(this,'content')">
      <?= nl2br(htmlspecialchars($n['content'])) ?>
    </div>

    <div class="toggle" onclick="toggleNote(this)" style="display:none">
      ▼ Show more
    </div>

    <?php if (!empty($n['labels'])): ?>
    <div class="labels">
      <?php foreach (array_filter(explode(',', $n['labels'])) as $l): ?>
        <span class="label"><?= htmlspecialchars(trim($l)) ?></span>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

  </div>
<?php endforeach; ?>
</div>

<script>
/* ========= LIVE SEARCH ========= */
const search = document.getElementById("search");
search.addEventListener("input", () => {
  const q = search.value.toLowerCase();
  document.querySelectorAll(".note").forEach(note => {
    note.style.display = note.innerText.toLowerCase().includes(q)
      ? "block" : "none";
  });
});

/* ========= INLINE EDIT ========= */
function saveEdit(el, field) {
  const note = el.closest(".note");
  fetch("update_note.php", {
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body:
      "id=" + encodeURIComponent(note.dataset.id) +
      "&field=" + encodeURIComponent(field) +
      "&value=" + encodeURIComponent(el.innerText)
  });
}

/* ========= SWIPE TO DELETE ========= */
let startX = 0;
document.querySelectorAll(".note").forEach(note => {
  note.addEventListener("touchstart", e => {
    startX = e.touches[0].clientX;
  });

  note.addEventListener("touchend", e => {
    const diff = startX - e.changedTouches[0].clientX;
    if (diff > 90) {
      fetch("delete_note.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "id=" + encodeURIComponent(note.dataset.id)
      });
      note.style.opacity = 0;
      setTimeout(() => note.remove(), 200);
    }
  });
});

/* ========= SHOW MORE / LESS ========= */
function toggleNote(el) {
  const content = el.previousElementSibling;
  content.classList.toggle("expanded");
  el.textContent = content.classList.contains("expanded")
    ? "▲ Show less"
    : "▼ Show more";
}

document.querySelectorAll(".note-content").forEach(c => {
  if (c.scrollHeight > 150) {
    c.nextElementSibling.style.display = "inline-block";
  }
});
</script>

</body>
</html>
