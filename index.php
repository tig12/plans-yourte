<?php
// Software released under the General Public License (version 2 or later), available at
// http://www.gnu.org/copyleft/gpl.html
/***********************************************************************************
Example of use of class Yurt

@version  1.0
@license  GPL
@author   Thierry Graff
@history 2007.05.04, 14h53 : Creation
**********************************************************************************/

$config = isset($_POST['config']) ? $_POST['config'] : '';

if($config == ''){
    displayForm();
}
else{
    compute();
    displayResults();
}


// ******************************************************
/**
    Fabrique des plans et stocke le resultat dans output/ 
**/
function compute(){
    require_once('src/Yurt.php');
    $y = new Yurt('config-yourte2007.txt');
    $output_dir = dirname(__FILE__) . '/output'; // no slash at the end
    $y->generateDocument($output_dir);
}// end compute


// ******************************************************
/**
    Affiche les résultats 
**/
function displayResults(){
    echo "Document g&eacute;n&eacute;r&eacute;<a href='output/'><br/>Voir le r&eacute;sultat</a>";
    
}// end displayResults

// ******************************************************
/**
    Affiche le formulaire 
**/
function displayForm(){
    
}// end displayForm

