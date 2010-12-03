<?php
// Software released under the General Public License (version 2 or later), available at
// http://www.gnu.org/copyleft/gpl.html
/***********************************************************************************
Example of use of class Yurt

@version  1.0
@license  GPL
@author   Thierry Graff
@phpVersion PHP5
@weblink  http://www.tig12.net
@history 2007.05.04, 14h53 : Creation
**********************************************************************************/

require_once('src/Yurt.php');
$y = new Yurt('config-yourte2007.txt');
$output_dir = '/www/web/tig12/tig12.net/www/pages/pratique/yourte/program/output'; // no slash at the end
$y->generateDocument($output_dir);
echo "Document g&eacute;n&eacute;r&eacute;<a href='output/'><br/>Voir le r&eacute;sultat</a>";
?>