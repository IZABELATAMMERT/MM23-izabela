<?php include __DIR__ . '/partials/header.php'; ?>
    <main class="container">
        <?php if(isset($_GET["name"]) && isset($_GET["age"])): ?>
        <h1>Hello<?=$_GET["name"]?> you are <?=$_GET["Age"]?> years old</h1>
        <?php endif; ?>
 <form action="/answer">
    <input name="name" placeholder="Name">
    <input name="age" placeholder="age">
    <input type="Submit">
    <button>Saada</button>
 </form>
    </main>
<?php include __DIR__ . '/partials/footer.php'; ?>