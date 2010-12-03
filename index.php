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

//echo "<pre>"; print_r($_POST); echo "</pre>";

$process = isset($_POST['config']);

//if(false){
if($process){
    if($_POST['response'] != $_POST['spamout']){
        die("spam out");
    }
    compute();
    displayResults();
}
else{
    displayForm();
}


// ******************************************************
/**
    Fabrique des plans et stocke le resultat dans output/ 
**/
function compute(){
    require_once('src/Yurt.php');
    $y = new Yurt($_POST['config']);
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
    $n1 = rand(0, 6);
    $n2 = rand(0, 6);
    $n = $n1 + $n2;
?>
<html>
    <head>
        <title>Calcul plan yourte</title>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    </head>
    <body style="background:lightyellow;">
        <form method="POST">
        Calcul du plan de yourte - zone d'édition : <br/>
        <textarea id="config" name="config" rows="30" cols="140">
            <?php?>
            </textarea>
            <div>
                Pour être sûr que vous êtes un humain (pas un robot spammeur) :
                Combien font <?php echo $n1; ?> + <?php echo $n2; ?> ?
                <input type="text" name="response"/>
            </div>
            <div><input type="submit" name="__Q__" value="Générer les plans"/></div>
            <div><input type="hidden" name="spamout" value="<?php echo $n; ?>"/></div>
        </form>
        <br/>Utilisation : 
        <ul>
            <li>Inspirez-vous d'une configuration valide, <a href='config-yourte.txt'>par exemple celle la</a></li>
            <li>Adaptez les valeurs à votre yourte</li>
            <li>Collez cette configuration dans la zone d'édition ci dessus</li>
            <li>Cliquez sur "Générer les plans"</li>
        </ul>
    </body>
</html>

<?php
}// end displayForm

