<?php
// Menu boczne dziennika. Przed include ustaw $strona, np. $strona = 'obecnosci';
?>
        <aside>
            <div class="menu">
<?php if ($rodzic) { ?>
                <div class="dziecko">
                    <h3><?php echo e($dziecko['imie'] . ' ' . $dziecko['nazwisko']); ?></h3>
                    <span>Grupa <?php echo e($dziecko['grupa']); ?> · <?php echo wiek($dziecko['data_urodzenia']); ?></span>
                </div>
<?php foreach ($dzieci as $d) { ?>
<?php if ($d['id'] != $dziecko['id']) { ?>
                <a href="?dziecko=<?php echo $d['id']; ?>">Przełącz na: <?php echo e($d['imie']); ?></a>
<?php } ?>
<?php } ?>
                <p>PANEL RODZICA</p>
<?php } else { ?>
                <div class="dziecko">
                    <h3>Grupa <?php echo e($grupa['nazwa']); ?></h3>
                    <span><?php echo e($grupa['sala']); ?> · <?php echo count($dzieci); ?> dzieci · <?php echo e($grupa['wiek']); ?></span>
                </div>
                <p>PANEL NAUCZYCIELA</p>
<?php } ?>
                <a href="../DziennikMojDzien/MojDzien.php"<?php if ($strona == 'mojdzien') echo ' class="wybrany"'; ?>>Mój dzień</a>
                <a href="../DziennikObecnosci/Obecnosci.php"<?php if ($strona == 'obecnosci') echo ' class="wybrany"'; ?>>Obecności</a>
                <a href="../DziennikWiadomosci/Wiadomosci.php"<?php if ($strona == 'wiadomosci') echo ' class="wybrany"'; ?>>Wiadomości <span>2</span></a>
                <a href="../DziennikJadlospis/Jadlospis.php"<?php if ($strona == 'jadlospis') echo ' class="wybrany"'; ?>>Jadłospis</a>
                <a href="#">Kalendarz</a>
<?php if ($rodzic) { ?>
                <a href="#">Płatności</a>
<?php } ?>
            </div>
            <div class="pomoc">
                <h4>Potrzebujesz pomocy?</h4>
                <span>Skontaktuj się z sekretariatem przedszkola.</span>
            </div>
        </aside>
