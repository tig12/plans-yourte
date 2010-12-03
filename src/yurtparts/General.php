<?php
// Software released under the General Public License (version 2 or later), available at
// http://www.gnu.org/copyleft/gpl.html
/****************************************************************************************
Variables g&eacute;n&eacute;rales de la yourte

@version  1.0
@license  GPL
@author   Thierry Graff
@weblink  http://www.tig12.net
@php      PHP5
@history 2007.03.13 : Creation
@history 2007.06.12 : transformation to a class
@history 2007.08.23 : debug for version 1.0
****************************************************************************************/
require_once(dirname(dirname(__FILE__)) . '/YurtPart.php');

class General extends YurtPart{
  
  public function toHtml($params = ''){
    // Valeurs &agrave; fixer &agrave; cette &eacute;tape
    $D = $this->yurt->getConfig('general', 'D'); // diam&egrave;tre de la yourte, en m
    $h = $this->yurt->getConfig('general', 'h'); // hauteur des murs au treillis, en m
    $pt = $this->yurt->getConfig('general', 'pt'); // pente du toit, en pourcentage
    $dc = $this->yurt->getConfig('general', 'dc'); // diam&egrave;tre de la couronne, en m
    $np = $this->yurt->getConfig('general', 'np'); // nombre de perches
    $eiv = $this->yurt->getConfig('general', 'eiv'); // &eacute;paisseur de l'isolant vertical, en m
    $eit = $this->yurt->getConfig('general', 'eit'); // &eacute;paisseur de l'isolant du toit, en m
    
    // *** Calculs ***
    $R = $D / 2;
    $rc = $dc / 2;
    $S = M_PI * $R * $R;
    $p = 2 * M_PI * $R;
    $alpha = atan($pt/100);
    $hp = ($R-$rc)*$pt/100; // h'
    $hs = $h + $hp; // h''
    $V1 = $S * $h;
    $V2 = $S * $hp / 2;
    $V = $V1 + $V2;
    //
    $res = '';
    $res .= "<table>\n";
    $res .= "<tr><th colspan='2'>G&eacute;n&eacute;ral</th></tr>\n";
    $res .= "<tr><td valign='top'>Diam&egrave;tre</td><td valign='top'><b>D = " . self::formatMeters($D) . "</b></td></tr>\n";
    $res .= "<tr><td valign='top'>Rayon</td><td valign='top'><b>R = " . self::formatMeters($R) . "</b></td></tr>\n";
    $res .= "<tr><td valign='top'>P&eacute;rim&egrave;tre</td><td valign='top'><b>p = " . self::formatMeters($p) . "</b></td></tr>\n";
    $res .= "<tr><td valign='top'>Surface au sol</td><td valign='top'><b>S = " . round($S, 2) . " m<sup>2</sup></b></td></tr>\n";
    $res .= "<tr><td valign='top'>Diam&egrave;tre couronne</td><td valign='top'><b>dc = " . self::formatMeters($dc) . "</b></td></tr>\n";
    $res .= "<tr><td valign='top'>Nombre de perches</td><td valign='top'><b>np = " . $np . "</b></td></tr>\n";
    //
    $res .= "<tr><th colspan='2'>Volumes</th></tr>\n";
    $res .= "<tr><td valign='top'>Du plancher au haut des murs</td><td valign='top'><b>V<sub>1</sub> = " . round($V1, 1) . " m<sup>3</sup></b></td></tr>\n";
    $res .= "<tr><td valign='top'>Du haut des murs au toit</td><td valign='top'><b>V<sub>2</sub> = " . round($V2, 1) . " m<sup>3</sup></b></td></tr>\n";
    $res .= "<tr><td valign='top'>Volume total</td><td valign='top'><b>V = " . round($V, 1) . " m<sup>3</sup></b></td></tr>\n";
    //
    $res .= "<tr><th colspan='2'>Pente toit</th></tr>\n";
    $res .= "<tr><td valign='top'>Pente du toit</td><td valign='top'><b>pt = $pt %</b></td></tr>\n";
    $res .= "<tr><td valign='top'>Angle du toit</td><td valign='top'>
             <b>&alpha; = " . round($alpha*180/M_PI, 1) . " &deg;</b>
             <br/>&nbsp;&nbsp; = " . $alpha . " radians</b>
             </td></tr>\n";
    //
    $res .= "<tr><th colspan='2'>Hauteurs</th></tr>\n";
    $res .= "<tr><td valign='top'>Hauteur des murs</td><td valign='top'><b>h = " . self::formatMeters($h) . "</b></td></tr>\n";
    $res .= "<tr><td valign='top'>Hauteur du toit</td><td valign='top'><b>h' = " . self::formatMeters($hp) . "</b></td></tr>\n";
    $res .= "<tr><td valign='top'>Hauteur totale</td><td valign='top'><b>h'' = " . self::formatMeters($hs) . "</b></td></tr>\n";
    //
    $res .= "<tr><th colspan='2'>Isolant</th></tr>\n";
    $res .= "<tr><td valign='top'>Epaisseur isolant vertical</td><td valign='top'><b>eiv = " . self::m2cm($eiv) . " cm</b></td></tr>\n";
    $res .= "<tr><td valign='top'>Epaisseur isolant toit</td><td valign='top'><b>eit = " . self::m2cm($eit) . " cm</b></td></tr>\n";
    $res .= "</table>\n";
    return $res;
  }// end toHtml
  
}// end class General
?>