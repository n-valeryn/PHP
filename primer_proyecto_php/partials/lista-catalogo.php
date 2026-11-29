<h2>Todas las películas</h2>
<section class="pelis-total">
    <?php foreach ($peliculas as $pelicula):
        
        pintarTarjeta($pelicula);
        
    
    endforeach;
    ?>
</section>


<?php $categoria = "Comedia"; ?>
<h2>Películas de <?=$categoria?> </h2>
<section class="pelis-filtro">
    <?php foreach ($peliculas as $pelicula):
        if ($pelicula["genero"]===$categoria):
    
            pintarTarjeta($pelicula);
        
        endif;
    endforeach;
    ?>
</section> 