<?php

function placesRestantes($capacite, $inscrits) {
    return $capacite - $inscrits;
}


function statutAtelier($places) {
    if ($places == 0) {
        return 'Complet';
    } elseif ($places <= 2) {
        return 'Dernières places';
    } else {
        return 'Disponible';
    }
}


function trouverAtelier($ateliers, $id) {
    foreach ($ateliers as $atelier) {
        if ($atelier['id'] == $id) {
            return $atelier; 
    }
    return null;
    }
}
