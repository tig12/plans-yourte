<?php
// Software released under the General Public License (version 2 or later), available at
// http://www.gnu.org/copyleft/gpl.html
/********************************************************************************
Entry point for yurt computation

@version  1.0
@license  GPL
@author   Thierry Graff
@weblink  http://www.tig12.net
@php      PHP5
@history  2007.05.26, 01h30 : Creation
********************************************************************************/

require_once('libext/parse_ini_file2.php');

class Yurt{
  
  /** The characteristics of this yurt, retrieved from config file */
  private $config = '';
  
  /** Data computed by yurt parts */
  protected $results = '';
  
  /** Used by YurtParts to store a result */
  public function setResults($key1, $key2, $value){
    $this->results[$key1][$key2] = $value;
  }
  
  /** Return a result computed by a part */
  public function getResults($key1, $key2){
    return $this->results[$key1][$key2];
  }
  /**
    Builds a Yurt object from config file.
    @param $configFile The file containing the yurt data
  */
  public function __construct($configFile){
    try{
      $config = parse_ini_file2($configFile);
      $this->config = $config;
    }
    catch(Exception $e){
      echo '<br/>Erreur : ' .  $e->getMessage() . "\n";
      exit;
    }
  }// end __construct
  
  /**
    Returns the characteristics of this yurt.
    Returns the complete array or part of it, depending on the values of $key1 and $key2
  */
  public function getConfig($key1='', $key2=''){
    if($key1 == '') return $this->config;
    if($key2 == '') return $this->config[$key1];
    return $this->config[$key1][$key2];
  }
  
  //********************* generateDocument ******************************
  /**
    Generates a document containing the plans of the yurt.
    Unique entry point of yurt API
    @param $outputDir The directory where the plans are saved
    @return true in case of normal execution
  */
  public function generateDocument($outputDir){
    try{
      $output = '';
      $toc = ''; // table of contents
      // Prepare output dir
      if(!is_dir($outputDir)){
        if(!@mkdir($outputDir))
          throw new Exception("Impossible de cr&eacute;er le r&eacute;pertoire $outputDir");
      }
      $config = $this->config;
      // compute alpha or pt
      if(isset($config['general']['pt'])){
        $config['general']['alpha'] = atan($config['general']['pt'] / 100);
        $config['general']['alpha_deg'] = $config['general']['alpha'] * 180 / M_PI;
      }
      else if(isset($config['general']['alpha_deg'])){
        $config['general']['alpha'] = $config['general']['alpha_deg'] * M_PI / 180;
        $config['general']['pt'] = 100 * atan($config['general']['alpha']);
      }
      $this->config = $config;
      //
      if($config['document']['general']){
        $toc .= '<a href="#general">G&eacute;n&eacute;ralit&eacute;s</a>&nbsp;';
        $output .= "<h1><a name='general'>G&eacute;n&eacute;ralit&eacute;s</a></h1>";
        require_once('yurtparts/General.php');
        $part = new General($this);
        if(!@copy("src/auxiliary_files/img_yourte_schema.jpg", "$outputDir/img_yourte_schema.jpg"))
          throw new Exception("Impossible d'&eacute;crire dans le r&eacute;pertoire $outputDir");
        $output .= "<table style='page-break-after:always;'><tr>\n";
        $output .= "<td valign='top'>\n";
        $output .= "<div class='result'>" . $part->toHtml() . "</div>";
        $output .= "</td>\n";
        $output .= "<td valign='top'>\n";
        $output .= "<img src='img_yourte_schema.jpg' alt='Yourte : chéma général'/>";
        $output .= "</td>\n";
        $output .= "</tr></table>\n";
      }
      //
      if($config['document']['floor']){
        $toc .= '<a href="#floor">Plancher</a>&nbsp;';
        $output .= "<h1><a name='floor'>Plancher</a></h1>";
        require_once('yurtparts/Floor.php');
        $part = new Floor($this);
        $output .= "<table style='page-break-after:always;'><tr>\n";
        $output .= "<td valign='top'>\n";
        $img = $part->toHtml('image');
        imagepng($img, "$outputDir/floor.png");
        $output .= "<img src='floor.png' alt='Plan d\'un élément de plancher'/>";
        $output .= "</td>\n";
        $output .= "<td valign='top'>\n";
        $output .= "<div class='result' style='margin-left:10px;'>" . $part->toHtml('table') . "</div>";
        $output .= "</td>\n";
        $output .= "</tr></table>\n";
      }
      //
      if($config['document']['poles']){
        $toc .= '<a href="#poles">Perches</a>&nbsp;';
        $output .= "<h1><a name='poles'>Perches</a></h1>";
        require_once('yurtparts/Poles.php');
        $poles = new Poles($this); // called $poles, not $part, because needed by LinenRoof
        if(!@copy("src/auxiliary_files/img_schema_perches.jpg", "$outputDir/img_schema_perches.jpg"))
          throw new Exception("Impossible d'&eacute;crire dans le r&eacute;pertoire $outputDir");
        $output .= "<table style='page-break-after:always;'><tr>\n";
        $output .= "<td valign='top'>\n";
        $output .= "<img src='img_schema_perches.jpg' alt='Yourte : schéma perches'/>";
        $output .= "</td>\n";
        $output .= "</tr><tr>\n";
        $output .= "<td valign='top'>\n";
        $output .= "<div class='result'>" . $poles->toHtml() . "</div>";
        $output .= "</td>\n";
        $output .= "</tr></table>\n";
      }
      //
      if($config['document']['crown']){
        $toc .= '<a href="#crown">Couronne</a>&nbsp;';
        $output .= "<h1><a name='crown'>Couronne</a></h1>";
        require_once('yurtparts/Crown.php');
        $part = new Crown($this);
        // main
        if(!@copy("src/auxiliary_files/img_couronne_details.jpg", "$outputDir/img_couronne_details.jpg"))
          throw new Exception("Impossible d'&eacute;crire 'img_couronne_details.jpg' dans le r&eacute;pertoire $outputDir");
        $output .= "<table><tr>\n";
        $output .= "<td valign='top'>\n";
        $output .= "<div class='result'>" . $part->toHtml('main') . "</div>";
        $output .= "</td>\n";
        $output .= "<td valign='top'>\n";
        $output .= "<img src='img_couronne_details.jpg' alt='Yourte : détail d'un trou dans la couronne'/>";
        $output .= "</td>\n";
        $output .= "</tr></table>\n";
        // plank
        $img = $part->toHtml('plank');
        imagepng($img, "$outputDir/crown_plank.png");
        $output .= '<h2>Mesures pour d&eacute;couper une planche</h2>';
        $output .= "<img src='crown_plank.png' alt='Mesures pour la découpe d\'une planche de la couronne'/>";
        $output .= "<div style='page-break-after:always;'></div>";
      }
      //
      if($config['document']['walls']){
        $toc .= '<a href="#walls">Treillis</a>&nbsp;';
        $output .= "<h1><a name='walls'>Treillis</a></h1>";
        require_once('yurtparts/Walls.php');
        $part = new Walls($this);
        $output .= "<div class='result'>" . $part->toHtml() . "</div>";
      }
      //
      if($config['document']['linen_roof']){
        $toc .= '<a href="#linen_roof">Toile du toit</a>&nbsp;';
        $output .= "<h1><a name='linen_roof'>Toile du toit</a></h1>";
        require_once('yurtparts/LinenRoof.php');
        // to create a LinenRoof object, we must have a Poles object, for $lp.
        if(!isset($poles)){
          throw new Exception("Besoin des perches pour calculer la toile du toit");
        }
        $part = new LinenRoof($this);
        // main
        if(!@copy("src/auxiliary_files/img_toile_toit3.jpg", "$outputDir/img_toile_toit3.jpg"))
          throw new Exception("Impossible d'&eacute;crire 'img_toile_toit3.jpg' dans le r&eacute;pertoire $outputDir");
        if(!@copy("src/auxiliary_files/img_toile_toit6.jpg", "$outputDir/img_toile_toit6.jpg"))
          throw new Exception("Impossible d'&eacute;crire 'img_toile_toit6.jpg' dans le r&eacute;pertoire $outputDir");
        $output .= "<table style='page-break-after:always;'><tr>\n";
        $output .= "<td valign='top'>\n";
        $output .= "<div class='result'>" . $part->toHtml() . "</div>";
        $output .= "</td>\n";
        $output .= "<td valign='top'>\n";
        $output .= "<img src='img_toile_toit3.jpg' alt='Toile du toit : schéma des longueurs'/>";
        $output .= "<br/><br/>";
        $output .= "<img src='img_toile_toit6.jpg' alt='Toile du toit : schéma de l'assemblage des bandes'/>";
        $output .= "</td>\n";
        $output .= "</tr></table>\n";
      }
      //
      global $HEADER, $FOOTER;
      $output = $HEADER . $toc . $output . $FOOTER;
      if(!@copy("src/auxiliary_files/style.css", "$outputDir/style.css"))
        throw new Exception("Impossible d'&eacute;crire 'style.css' dans le r&eacute;pertoire $outputDir");
      file_put_contents("$outputDir/index.html", $output);
      header("$outputDir/index.html");
    }
    catch(Exception $e){
      echo '<br/>Erreur : ' .  $e->getMessage() . "\n";
      exit;
    }
  }// end generateDocument
  
}// end class Yurt

$HEADER = <<<HEADER
    <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
    <html>
    <head>
      <link href="style.css" rel="stylesheet" type="text/css"/>
      <title>Plans de la yourte</title>
    </head>
    <body>
HEADER;

$FOOTER = <<<FOOTER
    </body>
    </html>
FOOTER;
?>