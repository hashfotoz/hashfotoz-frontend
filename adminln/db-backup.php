<?php
ob_start();
ob_clean();
session_start();
if($_SESSION['USER_ID']=='') header('Location:index.php');
include '../dilg/cnt/join.php';
extract($_REQUEST);
ini_set("max_execution_time", 300);
date_default_timezone_set("Asia/Kolkata");
$DateTime=date('d-m-Y_h-i-s',time());

$tables ='*';
  if($tables == '*')
  {
    $tables = array();
    $result = mysqli_query($conn,'SHOW TABLES');
    while($row = mysqli_fetch_row($result))
    {
      $tables[] = $row[0];
    }
  }
  else
  {
    $tables = is_array($tables) ? $tables : explode(',',$tables);
  }
  
  $return = 'SET FOREIGN_KEY_CHECKS=0;' . "\r\n";
  $return.= 'SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";' . "\r\n";
  $return.= 'SET AUTOCOMMIT=0;' . "\r\n";
  $return.= 'START TRANSACTION;' . "\r\n";
  
  
  foreach($tables as $table)
  {
    $result = mysqli_query($conn,'SELECT * FROM '.$table) or die(mysql_error());
    $num_fields = mysqli_num_fields($result) or die(mysql_error());
    if($table !='user') {
    $data.= 'DROP TABLE IF EXISTS '.$table.';';
    $row2 = mysqli_fetch_row(mysqli_query($conn,'SHOW CREATE TABLE '.$table));
    $data.= "\n\n".$row2[1].";\n\n";
    
    for ($i = 0; $i<$num_fields; $i++) 
    {
      while($row = mysqli_fetch_row($result))
      {
        $data.= 'INSERT INTO '.$table.' VALUES(';
        for($x=0; $x<$num_fields; $x++) 
        {
          $row[$x] = addslashes($row[$x]);
		  $row[$x] = clean($row[$x]); // CLEAN QUERIES
          if (isset($row[$x])) { 
		  	$data.= '"'.$row[$x].'"' ; 
		  } else { 
		  	$data.= '""'; 
		  }
		  
          if ($x<($num_fields-1)) { 
		  	$data.= ','; 
		  }
        }  // end of the for loop 2
        $data.= ");\n";
      } // end of the while loop 
    } // end of the for loop 1
	
    $data.="\n\n\n";
	}
  }  // end of the foreach*/  
   $return .= 'SET FOREIGN_KEY_CHECKS=1;' . "\r\n";
	$return.= 'COMMIT;';  
  //SAVE THE BACKUP AS SQL FILE
  $handle = fopen('../uploads/123cbe-blog-Database-Backup-'.$DateTime.'.sql','w+');
  fwrite($handle,$data);
  fclose($handle);
 //$file=$DbName.'-Database-Backup-'.date('Y-m-d').'.sql';
//  CLEAN THE QUERIES

function clean($str) {
	if(@isset($str)){
		$str = @trim($str);
		if(get_magic_quotes_gpc()) {
			$str = stripslashes($str);
		}
		return mysqli_real_escape_string($str);
	}
	else{
		return 'NULL';
	}
}

// for images download starts
// Get real path for our folder
$rootPath = realpath('../uploads/');

// Initialize archive object
$zip = new ZipArchive();
$zip->open('123cbe-blog-Backup-'.$DateTime.'.zip', ZipArchive::CREATE | ZipArchive::OVERWRITE);

// Create recursive directory iterator
/** @var SplFileInfo[] $files */
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($rootPath),
    RecursiveIteratorIterator::LEAVES_ONLY
);

foreach ($files as $name => $file)
{
    // Skip directories (they would be added automatically)
    if (!$file->isDir())
    {
        // Get real and relative path for current file
        $filePath = $file->getRealPath();
        $relativePath = substr($filePath, strlen($rootPath) + 1);

        // Add current file to archive
		if(!strstr($file,'.php')) $zip->addFile($filePath, 'uploads/'.$relativePath);
        //$zip->addFile($filePath, $relativePath);
    }
}

// Zip archive will be created only after closing object
$zip->close();
$zipname='123cbe-blog-Backup-'.$DateTime.'.zip';
header('Content-Type: application/zip');
header('Content-disposition: attachment; filename='.$zipname);
header('Content-Length: ' . filesize($zipname));
readfile($zipname);
unlink($zipname);	
unlink('../uploads/123cbe-blog-Database-Backup-'.$DateTime.'.sql');	
// for image download ends


?>