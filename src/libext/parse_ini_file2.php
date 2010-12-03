<?php 
// Software released under the General Public License (version 2 or later), available at
// http://www.gnu.org/copyleft/gpl.html
/****************************************************************************************
Works like php function parse_ini_file(), but tolerates also C-like comments (single and multi line)

@version  1.0
@license  GPL
@author   Thierry Graff
@weblink  http://www.tig12.net
@php      PHP5
@history 2007.06.12 : Creation
****************************************************************************************/


  
//******************** parse_ini_file2 *******************************
/** 
*/
function parse_ini_file2($fileName){
  $str = file_get_contents($fileName);
  $str = removeCLikeComments($str);
  $tmpfile = '/tmp/tmp_parseinifile2'; // must be writable
  file_put_contents($tmpfile, $str);
  $array = parse_ini_file($tmpfile, true);
  unlink($tmpfile);
  return $array;
}// end parse_ini_file2
      

// Removes classical "/* ... */" and "//" comments 
function removeCLikeComments($str){
  // remove "/* ... */" comments
  $str = preg_replace("/\/\*.*?\*\//s", '', $str);
  // remove "//" comments
  $str = preg_replace("/\/\/.*/", '', $str);
  return $str;
} // end removeCLikeComments

?>