<!-- Footer du site inclus dans tout les fichiers PHP/HTML du site -->

<?php include "infos.php"; ?>
<footer class="page-footer">
    <div class="page-footer-line"></div>
    <p><?php echo $entreprise . " - " . $ville . " - " . $telephone . " - " . $annee;?></p>
    <p><?php echo "Secteur d'activité : " . $secteur;?> 
</footer>