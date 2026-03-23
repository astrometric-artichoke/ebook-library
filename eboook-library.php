<!DOCTYPE html>
<html lang="en">
<head>
  <title>Library</title>

          
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Archivo+Black&family=Edu+NSW+ACT+Cursive:wght@400..700&family=Saira+Condensed:wght@100;200;300;400;500;600;700;800;900&family=Savate:ital,wght@0,200..900;1,200..900&family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&family=Special+Elite&display=swap" rel="stylesheet">

<style>

body {
  font-family: "Lato", sans-serif;
  font-size: 18px;
  background-color: rgba(209, 205, 205, 1); 
}

.fileType {
    font-family: "Lucida Console", "Courier New", monospace;
    background-color: rgba(72, 72, 74, 1);
    border-radius: 3px;
    padding: 2px; 
    padding-left: 5px;
	  padding-right: 5px;
    color: rgba(237, 239, 150, 1);
    justify-content: center;
    font-size: 14px;
}

.special-elite-regular {
  font-family: "Special Elite", system-ui;
  font-size: 16px;
  font-weight: 400;
  font-style: normal;
}

.page-title {
  font-family: "Special Elite", system-ui;
  font-size: 36px;
  font-weight: 600;
  font-style: normal;
  text-align: center;
}

.arrow {
  border: solid grey; 
  border-width: 0 3px 3px 0;
  display: inline-block;
  padding: 3px;
  transition: transform 0.3s ease; /* Smooth transition for rotation */
}

.arrow-right {
  border: solid grey; /*  border: solid black; */
  border-width: 0 3px 3px 0;
  display: inline-block;
  padding: 3px;
  transform: rotate(-45deg);
  transition: transform 0.3s ease; /* Smooth transition for rotation */
}

.arrow-down {
  border: solid grey; /*  border: solid black; */
  border-width: 0 3px 3px 0;
  display: inline-block;
  padding: 3px;
  transform: rotate(405deg); /* (360 + 45) = 405deg: spin around once (360) then 45deg */ /* rotate(45deg); */
  transition: transform 0.3s ease; /* Smooth transition for rotation */
}

.directory-button {
  background-color: rgba(93, 93, 114, 1); 
  color: rgba(255, 211, 50, 1); 
  font-family: "Saira Condensed", sans-serif;
  font-weight: 400;
  font-style: normal;
  border-radius: 5px;
  padding: 0px 5px 0px 5px; /* padding: top right bottom left; */
  padding-left: 5px;
  padding-right: 5px;
  border: none;
  /* outline: none; */
  font-size: 20px;
  cursor: pointer;  
  margin: 5px 0px 5px 0px;	/* margin: top right bottom left; */
}

.directory-button:hover {
  box-shadow: 3px 3px 6px 0px rgba(90, 90, 90, 0.6);
  font-weight: 600;
}

.content {
  padding: 0 18px;
  display: none;
  overflow: hidden;
  background-color: inherit;
}


.header-box {
  background-color: rgba(93, 93, 114, 1); 
  padding: 25px;
  vertical-align: middle;
  font-family: "Special Elite", system-ui;
  font-size: 36px;
  font-weight: 600;
  font-style: normal;
  text-align: left;
  border-radius: 5px;
  display: grid; 
  grid-template-columns:  75% auto 150px; /*auto 200px; */
}

.other-link {
  background-color: inherit;
  font-family: "Saira Condensed", sans-serif;
  text-decoration: underline;
  font-weight: 400;
  font-style: normal;
  /*color: white;*/
  cursor: pointer;
  padding: 5px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 18px;
}

.button {
  border-radius: 5px;
  background-color: inherit;
  border: none;
  color: white;
  padding: 5px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
  transition-duration: 0.4s;
}

.header-link {
  /*background-color: inherit;*/
  font-family: "Saira Condensed", sans-serif;
  text-decoration: none;
  font-weight: 400;
  font-style: normal;
  color: white;
  cursor: pointer;
  /*padding: 5px;*/
  border: none;
  text-align: right;
  outline: none;
  font-size: 16px;
  outline: 0px;
  margin-top: auto;
  margin-bottom: auto;
}

.header-link a {
  font-family: "Saira Condensed", sans-serif;
  color: rgba(245, 240, 222, 1); 
  text-decoration: none;
  border-radius: 5px;
  background-color: rgba(121, 121, 130, 1);
  padding: 5px 10px 5px 10px;
}

.header-link a:link {
  font-family: "Saira Condensed", sans-serif;
  color: rgba(245, 240, 222, 1); 
  text-decoration: none;
  border-radius: 5px;
  background-color: rgba(120, 120, 145, 1);
  padding: 0px 15px 0px 15px;
}

.header-link a:hover {
  /* box-shadow: 0 3px 3px 0 rgba(0,0,0,0.6); */
  box-shadow: 3px 3px 0px 0px rgba(80, 80, 82, 1);   /* right bottom
  /*background-color: rgba(57, 57, 71, 1); */
  background-color: rgba(121, 121, 130, 1);
  /* color: rgba(241, 252, 141, 1); */
  font-weight: 600;
  text-decoration: none;
}

.file-stats {
  background-color: inherit;
  font-family: "Saira Condensed", sans-serif;
  text-decoration: none;
  font-weight: 400;
  font-style: normal;
  color: white;
  padding: 5px;
  border: none;
  text-align: right;
  outline: none;
  font-size: 14px;
}

.stats-container {
  font-family: "Saira Condensed", sans-serif;
  display: grid;
  grid-template-columns: 50px 50px auto;
  gap: 0px;
  background-color: inherit;
  padding: 1px;
  border: 1px solid white;  /* remove after testing */
}

.stats-container div {
  color: white;
  padding: 0px;
  border: inherit;
}

.stats-header {
  grid-column: 1 / span 3;
  text-align: center;
}

.alt-stats-container {
  font-family: "Saira Condensed", sans-serif;
  display: grid;
  grid-template-columns: 60px 60px 100px 10px 60px 60px 100px;
  gap: 5px;
  background-color: rgba(90, 90, 108, 1);
  /* background-color: rgba(120, 120, 128, 1);*/
  background-color: rgba(172, 172, 177, 1);
  padding: 5px;
  /*border: 1px solid white; */ /* remove after testing */
  width: fit-content;
}

.alt-stats-container div {
  color: white;
  padding: 0px 5px 0px 5px;
  border: inherit;
  background-color: rgba(98, 98, 119, 1);
}

.alt-stats-header {
  background-color: rgba(41, 41, 54, 1);
  grid-column: 1 / span 7;
  text-align: center;
  font-weight: 600;
  font-size: 20px;
}

.linked-content {
  font-family: "Lato", sans-serif;
  /* font-family: "Saira Condensed", sans-serif; */
  font-size: 16px;
  font-weight: 400;
  background-color: rgba(90, 90, 108, 1); 
  color: white; 
  /*background-color: rgb(169, 169, 173);
  color: white;*/
  border-radius: 3px;
  /* border: 1px solid black; */
}

.linked-content:visited {
	color: white;
  padding: 0px 5px 0px 5px;
}

.linked-content:link {
	color: white;
  padding: 0px 5px 0px 5px;
}

.linked-content:hover {
  box-shadow: 3px 3px 6px 0px rgba(90, 90, 90, 0.6);
  background-color: rgba(57, 57, 71, 1); 
  color: rgba(241, 252, 141, 1); 
  /* font-weight: 600; */
  /* padding-right: 10px;  illusion of bringing button forward on hover */
}

.file-stats-copy {
  background-color: inherit;
  font-family: "Saira Condensed", sans-serif;
  text-decoration: none;
  font-weight: 400;
  font-style: normal;
  color: white;
  padding: 5px;
  border: none;
  text-align: right;
  outline: none;
  font-size: 14px;
}

.stats-dropdown {
  position: relative;
  cursor: pointer;
  text-align: right;
  margin-top: auto;
  margin-bottom: auto;
}

.stats-dropdown-content {
  display: none;
  position: absolute;
  font-size: 14px;
  right: 0;
}

.stats-dropdown:hover .stats-dropdown-content {
  display: block;
  overflow: auto;
}

.header-box-label {
  position: relative;
  font-size: 16px;
  font-family: "Saira Condensed", sans-serif;
  color: rgba(245, 240, 222, 1); 
  cursor: pointer;
  text-decoration: none;
  border-radius: 5px;
  background-color: rgba(121, 121, 130, 1);
  padding-left: 5px;
  padding-right: 5px;
  /*border: none;*/
  text-align: right;
  outline: 0px;
  margin-top: auto;
  margin-bottom: auto;
}

.header-box-option {
  /* copy of stats-dropdown */
  position: relative;
  cursor: pointer;
  text-align: right;
  margin-top: auto;
  margin-bottom: auto;
}
.dot {
  color: grey;
  font-size: 12px;
}

.header-box-label:hover + #dot1 {
  box-shadow: 3px 3px 0px 0px rgb(80, 80, 80); 
  font-weight: 600;
  color: rgb(67, 214, 30);
}

.header-box-title {
  padding: 10px;
  font-size: 50px;
  grid-column: 1 / span 2;
  grid-row: 1 / span 2;
  text-align: left;
  vertical-align: middle;
}

a:link {
    color: rgb(8, 4, 29);
    padding: 0px; /* 5px */
    text-decoration: none;
}

a:visited {
  color: rgb(6, 12, 95);
  text-decoration-color: rgb(6, 12, 95);
  text-decoration: none;
}

a:hover {
    background-color: rgb(8, 4, 29);
    color:  rgb(172, 208, 255); 
    text-decoration: none;
    border-radius: 2px;
    padding-left: 3px;
    padding-right: 3px;
}

a:active {
    background-color: grey;
    color: white;
    text-decoration: none;
}

</style>
</head>
<body>


<?php

// BEGIN user defined variables

$libraryName = "My Library";                          
  // $libraryName will apear in the page heading.

$libraryImage = "./images/bookstack.svg";

$displayFileTypes = "pdf,epub,mobi,txt,azw3,html,cbr";
  // File types to show on the page. Case-insensitive, i.e., pdf will return pdf and PDF.

$rootDir = "/books/";                                     
  /*  The location of the books directory. 
      This path needs to be configured in the Apache-PHP docker setup.
      Example: -v '/mnt/user/media/books/':'/books':'ro'
      $ignoreDirs = "/books/books_reorganized/, /books/TestDir/";   */

$ignoreDirs = "/books/TestDir/"; 
  /*  $ignoreDirs is a comma-delimited list of directories to ignore. 
      Content of these directories will not appear on the web page.
      Examples: 
      $ignoreDirs = "/books/test/"; 
      $ignoreDirs = "/books/test/, /books/test2/, /books/test3/";   */

$writeLibraryJsonToDisk = true;
  /*  When true discovered library data will be written to $localJsonFile.
      Write access is not needed for functionality but may come in handy if we want to access the data with external apps.  */

$libraryJsonFile = './resources/librarydata.json';               
  // When $writeLibraryJsonToDisk == true, write discovered library to this JSON file.
  // This file will be overwritten every time the PHP script executes.
  // The path is relative to where this PHP page is located.

// END user defined variables

$displayFileTypesList = str_replace(' ','',$displayFileTypes);  // strip spaces from $displayFileTypes

// BEGIN PHP functions

function getSubDirsOf($thisDir) {
// Returns the subdirectories under $thisDir.
    $subDirectories = glob($thisDir . '*/');
    return $subDirectories;
}


function getContents($thisDir) {
  // Return array of files in $thisDir directory.

  // Escape brackets. If non-escaped brackets are present in the directory name, files won't be returned.
  $thisDir = str_replace('[', '\[', (str_replace(']', '\]', $thisDir)));
 
  $epochTimestamp = time();
  $formattedTimestampLocal = date('Y-m-d H:i:s', time());
  $dateAddedLocal = date('Y-m-d H:i:s', time());
  $tmpBookFiles = glob($thisDir . "*.*", \GLOB_BRACE);
  // $tmpBookFiles = glob($thisDir . '*');
  foreach ($tmpBookFiles as $bf) {
    if (is_dir($bf) != true) {
      $bfSize = filesize($bf);
      $bookFiles[] = array("fileName"=>$bf,"fileSize"=>$bfSize, "localTimeAdded"=>$formattedTimestampLocal, "epochTimeAdded"=>$epochTimestamp);
    }
  }
  return $bookFiles;
}

function human_filesize($bytes, $decimals = 1) {
  // return human readable size.
  // Example:  150 = 150B, 1500 = 1.5KB, 1500000 = 1.5MB, 1500000000 = 1.5GB, 1500000000000 = 1.5TB
    $factor = floor((strlen($bytes) - 1) / 3);
    if ($factor > 0) $sz = 'KMGT';
    return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . @$sz[$factor - 1] . 'B';
}

function writeToFile($fileContents, $filename) {
  $target = 'resources/' . $filename;
  $bytesWritten = file_put_contents($target, $fileContents);
}

function getStringBetween($fullString,$startString,$endString) {
    $startPos = strpos($fullString, $startString);
    $startPos += strlen($startString);
    $endPos = strpos($fullString, $endString, $startPos);
    return substr($fullString, $startPos, ($endPos - $startPos));
}

function jsonQuery($jsonString, $property, $value) {
  $returnArray = array();
  $q_directoryObjects = json_decode($jsonString, true);
  foreach($q_directoryObjects['directories'] as $qKey1 => $qEntry) {
    if ($qEntry[$property] == $value) {
      $returnArray[] = $qEntry; //['fullPath'];
    }
  }
   
   return $returnArray;
}

function writeToFileHtmlOut($data) {
    $targetFile = 'resources/htmlOut.out';
    $bytesWritten = file_put_contents($targetFile, $data);
}

function writeJsonToFile($data) {
  global $libraryJsonFile;
  // $filename = $libraryJsonFile;

  // 2. Encode to JSON
  $jsonString = json_encode($data, JSON_PRETTY_PRINT);

  // Check if encoding was successful
  if ($jsonString === false) {
      echo "Error encoding JSON: " . json_last_error_msg();
      exit();
  }

  // 3. Write to file
  $bytesWritten = file_put_contents($libraryJsonFile, $jsonString);


  if ($bytesWritten == false) {
      echo "<h1>Error writing JSON data to $libraryJsonFilename.</h1>";
  }

}


function getFileStats($libraryData) {
// get file stats

  global $fileTypeFilterEnabled;
  global $filteredFileTypes;

  /*
  if ($fileTypeFilterEnabled) {
    foreach ($filteredFileTypes as $fft) { 
      echo '<!-- ' . $fft . ' -->' . "\n";
    }
  }
  */
    foreach ($libraryData['directories'] as $dirObjIndex => $dirObject) {
      $bookFiles = $dirObject['bookFiles'];
      foreach ($bookFiles as $bhItem) {
        $thisFileType = pathinfo($bhItem['fileName'], PATHINFO_EXTENSION);
        $thisFileSize = $bhItem['fileSize'];
        //  echo $thisFileType . ': ' . $thisFileSize . '<br>' . "\n";
        $fileTypeArray[] = strtolower($thisFileType);   // convert to lower so file types are case-insensitive. i.e., jpg == JPG
        $fileSizeArray[] = $thisFileSize;
        $fileCombinedArray[] = strtolower($thisFileType) . ',' . $thisFileSize;
      }
    }

    $totalSize = 0; 
    $totalFileCount = 0;

    $uFileTypes = array_unique($fileTypeArray);

   //  echo "\n" . '<!-- unique filetypes -->' . "\n";
    foreach ($uFileTypes as $u) {
      $fileSizeSum = 0;
      $fileTypeCount = 0;
     //  echo '  <!-- ' . $u . '-->' . "\n";
      foreach ($fileCombinedArray as $fcRecord) {
        $fcrArray = explode(',', $fcRecord);
        if ($fcrArray[0] == $u) {
          $fileSizeSum = ($fileSizeSum + $fcrArray[1]);
          $fileTypeCount++;
        }
      }
     //  echo '  <!-- ' . $u . '  fileSizeSum: ' . $fileSizeSum . ', count: ' . $fileTypeCount . '  -->' . "\n";
      $fileStatsRecords[] = array("fileType"=>$u, "count"=>$fileTypeCount, "sizeSum"=>$fileSizeSum);
      if ($fileTypeFilterEnabled && in_array(strtolower($u), $filteredFileTypes)) {
        //  echo '<!-- ' . $u . ' is in array filteredFileTypes' . ' --> ' . "\n";
        $filteredFileStatsRecords[] = array("fileType"=>$u, "count"=>$fileTypeCount, "sizeSum"=>$fileSizeSum);
      }
    }

    
    if ($fileTypeFilterEnabled) { 
       $filteredFilesCount = array_sum(array_column($filteredFileStatsRecords, 'count'));
       $filteredFilesSize = array_sum(array_column($filteredFileStatsRecords, 'sizeSum'));
    }
    
    $allFilesCount = array_sum(array_column($fileStatsRecords, 'count'));
    $allFilesSize = array_sum(array_column($fileStatsRecords, 'sizeSum'));

    $fileSizeInfo = array_column($fileStatsRecords, 'sizeSum');
    $fileCountInfo = array_column($fileStatsRecords, 'count');
    array_multisort($fileCountInfo, SORT_DESC, $fileStatsRecords);

    $fileMaxIndex = (count($fileStatsRecords) -1);

    $fileStats = '<div class="stats-dropdown">' . "\n" . '<span class="header-box-label">Library Stats</span>' . "\n" . 
      '<span id="dot1" class="dot">&#9673</span>' . "\n";
    $fileStats = $fileStats . '  ' . '<div class="stats-dropdown-content">' . "\n";
    $fileStats = $fileStats . '  ' . '<div class="alt-stats-container">' . "\n";
    if ($fileTypeFilterEnabled) { 
      $fileStats = $fileStats . '  ' . '<div class="alt-stats-header">' . 'Filtered Files ' . '( ' . human_filesize($filteredFilesSize) . ' in ' . $filteredFilesCount . ' files )' . '</div>' . "\n";
      $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Type</div>' . "\n";
      $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Count</div>' . "\n";
      $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Size</div>' . "\n";
      $fileStats = $fileStats . '  ' . '<div style="background-color: inherit;"></div>' . "\n";
        
      $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Type</div>' . "\n";
      $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Count</div>' . "\n";
      $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Size</div>' . "\n";
      $colCount=0;
      foreach ($filteredFileStatsRecords as $fRecord) {
        $colCount++;
        $fileStats = $fileStats . '  ' . '<div>' . $fRecord['fileType'] . '</div>' . "\n";
        $fileStats = $fileStats . '  ' . '<div style="text-align: right;">' . $fRecord['count'] . '</div>' . "\n";
        $fileStats = $fileStats . '  ' . '<div style="text-align: right;">' . human_filesize($fRecord['sizeSum']) . '</div>' . "\n";
        if ($colCount == 1) { // We're doing 2 filetype stats per row with a gutter/epty <DIV> in between them.
                              // This outputs the gutter <div></div> only after the first filetype stats.
          $fileStats = $fileStats . '<div style="background-color: inherit; padding: 0px;"></div>';
        } elseif ($colCount > 1) {
            $colCount = 0;
        }
        // $colCount++;
        $fileStats = $fileStats . "\n";
      }

    }
    // Now get all stats

    
    $fileStats = $fileStats . '  ' . '<div class="alt-stats-header">' . 'All Files ' .  '( ' . human_filesize($allFilesSize) . ' in ' . $allFilesCount . ' files )' . '</div>' . "\n";
    //'</div>' . "\n";
    $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Type</div>' . "\n";
    $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Count</div>' . "\n";
    $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Size</div>' . "\n";
    $fileStats = $fileStats . '  ' . '<div style="background-color: inherit;"></div>' . "\n";
      
    $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Type</div>' . "\n";
    $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Count</div>' . "\n";
    $fileStats = $fileStats . '  ' . '<div style="text-align: center; font-weight: 600; color: rgba(255, 211, 50, 1);">Size</div>' . "\n";
    $colCount=0;

      foreach ($fileStatsRecords as $fRecord) {
        $colCount++;
        //$fileStats = $fileStats . '<!-- colCount: ' . $colCount . ' -->' . "\n";
        $fileStats = $fileStats . '  ' . '<div>' . $fRecord['fileType'] . '</div>' . "\n";
        $fileStats = $fileStats . '  ' . '<div style="text-align: right;">' . $fRecord['count'] . '</div>' . "\n";
        $fileStats = $fileStats . '  ' . '<div style="text-align: right;">' . human_filesize($fRecord['sizeSum']) . '</div>' . "\n";
        if ($colCount == 1) { // We're doing 2 filetype stats per row with a gutter/epty <DIV> in between them.
                              // This outputs the gutter <div></div> only after the first filetype stats.
          //$fileStats = $fileStats . '<!-- colCount: ' . $colCount . ' -->' . "\n";
          $fileStats = $fileStats . '<div style="background-color: inherit; padding: 0px;"></div>';
        } elseif ($colCount > 1) {
            $colCount = 0;
        }
        // $colCount++;
        $fileStats = $fileStats . "\n";
    }

    $fileStats = $fileStats . '</div>' . "\n" . '</div>' . "\n" . '</div>' . "\n"; 

    return $fileStats;

} // END getFileStats();

// Move JSON creation to a function

function genLibraryJson($rootDir) {

global $displayFileTypes;
global $ignoreDirs;
global $displayFileTypesList;

$rootSubDirs = getSubDirsOf($rootDir);

echo '<!-- DEBUG' . "\n";
echo 'rootSubDirs: ' . "\n";

foreach ($rootSubDirs as $r) {
  echo ' ' . $r  . "\n";
}

echo "\n";
echo 'displayFileTypes: ' . "\n";
echo ' ' . $displayFileTypes . "\n";

echo ' -->' . "\n";


$validRootSubDirs = array(); 

$subDirs = array();
$allSubDirs = array();
$itemIndex=0;
// $data = array();

$epochTimestamp = time();
$formattedTimestamp = date('Y-m-d H:i:s', time());
$data['comments'] = [['createdBy' => basename(__FILE__),
'epochTimestamp' => $epochTimestamp,
'formattedTimestamp' => $formattedTimestamp]];

//echo "\n" . '<!-- myFileTypes count: -->' . "\n";
//echo '<!-- ' . count(explode(',', $displayFileTypesList)) . ' --> ' . "\n";

if ($displayFileTypesList == "") {
  $data['filters'] = [['fileTypes' => [] ]];  
} else {
  $data['filters'] = [['fileTypes' => explode(',', $displayFileTypesList)]];
}

$subDirArray = array();
$rootDirArray = array();
$ignoreDirArray = explode(',', str_replace(' ', '', $ignoreDirs));  // Create array from user-defined $ignoreDirs.

foreach ($rootSubDirs as $idx1 => $thisDir) {
    if (! in_array($thisDir, $ignoreDirArray)) {  // If $thisDir is not in the user-defined list of $ignoreDirs.
      $fullPath = $thisDir;
      $rootDirArray[] = $fullPath;
      $thisBasename = basename($fullPath);
      $parentDirectory = substr($fullPath, 0, (strlen($fullPath) - strlen($thisBasename)-1));
      $relativeDepth = substr_count($fullPath, "/");
      $directoryDepth = (substr_count($fullPath, "/") - $relativeDepth);
      
      if (isset($data['directories']) && is_array($data['directories'])) {
            $data['directories'][] = ['rootIndex' => $idx1,
              'fullPath' => $fullPath,
            'directory' => $thisBasename, 
            'parentDirectory' => $parentDirectory,
            'directoryDepth' => $directoryDepth];
        } else {
            $data['directories'] = [['rootIndex' => $idx1,
            'fullPath' => $fullPath,
            'directory' => $thisBasename, 
            'parentDirectory' => $parentDirectory,
            'directoryDepth' => $directoryDepth]];
        }
    }
}

// root directories are populated

$debugOn = false;

if ($debugOn == true) {

  $directoryObjects = json_encode($data); //, JSON_PRETTY_PRINT);
  $directoryObjects_decoded = json_decode($directoryObjects, true);
  foreach($directoryObjects_decoded['directories'] as $key => $value) {
    foreach($value as $vkey => $vvalue) {
    echo $vkey . ' : ' . $vvalue . '<br>';
    }
    echo '<br>';
  }

}

$loopCount = 1;


$directoryObjects = json_encode($data); 
$directoryObjects_decoded = json_decode($directoryObjects, true);


$maxRootIndex = (count($directoryObjects_decoded['directories'])-1);

$thisForLoop = 0;
for ($r = 0; $r <= $maxRootIndex; $r++) {
  $rdIndex = $r;
  $d = 0;
  $thisForLoop++;
  $loopCount = 0;
  $rootDirIndex = $rdIndex;
  $loopCount = 1;
  
  $thisDoLoop=0;


  do {
    $thisDoLoop++;
    $foundThisLoop = 0;
    $loopCount = 0;
    
    foreach($directoryObjects_decoded['directories'] as $key => $value) {
      
      if ($value['directoryDepth'] == $d && $value['rootIndex'] == $rdIndex) {
        $fullPath = $value['fullPath'];
        $subDirectories = getSubDirsOf($fullPath);
        $subDirCount = count($subDirectories);
        $loopCount = ($loopCount + $subDirCount);
        
        if ($subDirCount > 0 ) {
          foreach ($subDirectories as $sdIndex => $sd) {
            if (isset($data['directories']) && is_array($data['directories'])) {
              $data['directories'][] = ['rootIndex' => $rootDirIndex,
              'fullPath' => $sd,
              'directory' => basename($sd), 
              'parentDirectory' => $fullPath,
              'directoryDepth' => ($d + 1) ];
            } else {
                $data['directories'] = [['rootIndex' => $rootDirIndex,
                'fullPath' => $sd,
                'directory' => $basename($sd), 
                'parentDirectory' => $fullPath,
                'directoryDepth' => ($d + 1) ]];
            }
          }
        }
      }  
    }
    
    
    $d++;
    $directoryObjects = json_encode($data); //, JSON_PRETTY_PRINT);
    $directoryObjects_decoded = json_decode($directoryObjects, true);
  } while ($loopCount > 0 && $thisDoLoop > 0);

}


if ($debugOn == true) {
  echo '<h1>All Directories</h1>';
  $directoryObjects = json_encode($data); //, JSON_PRETTY_PRINT);
  $directoryObjects_decoded = json_decode($directoryObjects, true);
  foreach($directoryObjects_decoded['directories'] as $key => $value) {
    foreach($value as $vkey => $vvalue) {
    echo $vkey . ' : ' . $vvalue . '<br>';
    }
    echo '<br>';
  }

}

//Populate books

foreach($data['directories'] as $key => $entry) {
  $fullPath = $entry['fullPath'];   //$entry['parentDirectory'] . $entry['directory'] . "/";
  $booksHere = getContents($fullPath);
  $data['directories'][$key]['bookFiles'] = $booksHere;
} // JSON population complete.

return array($maxRootIndex, $data);

} // end genLibraryJSON function

// End of Functions

//var_dump(genLibraryJson($rootDir));

$libraryDataBTJ = genLibraryJson($rootDir);

$maxRootIndex = $libraryDataBTJ[0];
$data = $libraryDataBTJ[1];

if ($writeLibraryJsonToDisk) {
  writeJsonToFile($data);   // JSON is now written to local file.
}


$jsonString = json_encode($data, JSON_PRETTY_PRINT);

$directoryObjects_decoded = json_decode($jsonString, true);
$relativeDepth=2;

$debugOn = false;

$htmlOut = "";
// $htmlButtonOpen = '<button type="button" class="collapsible">';

// * See if we're using these variables:
$htmlButtonOpen = "\n" . '<button type="button" class="collapsible">' . "\n" . '<span class="arrow-right"></span>&nbsp;' . '<span class="directory-button">';
// $htmlButtonOpen0 = "\n" . '<button type="button" class="collapsible">' . "\n" . '<span class="arrow-right"></span>&nbsp;' . '<span class="directory-button-0">';
//$htmlButtonClose = '</button>' . "\n";
$htmlButtonClose = '</span>' . "\n" . '</button>' . "\n";
$htmlDivContentOpen = "\n" . '<div class="content">' . "\n";
$htmlDivClose = "\n" . '</div>';
$openDivs = 0;
$closeDivs = 0;
$lastDirDepth = 0;
$lastDepth = 0;
$htmlWholePage = "";
$thisDirectoryDepth = 0;

$filteredFileTypes =  $directoryObjects_decoded['filters'][0]['fileTypes']; 

if (count($filteredFileTypes) > 0) {
  $fileTypeFilterEnabled = true;
} else {
  $fileTypeFilterEnabled = false;
}

$logFile = "";
$debugHtml = "";
$validFileTypes = explode(',', str_replace(' ','', $displayFileTypesList));

$fileStatsDropdown = getFileStats($data); //getFileStats(json_decode($data, true));

$pageHeader = '<div class="header-box">' . "\n" . 
 '  <div class="header-box-title">' . "\n" .
 '   ' . '<img src="images/bookstack.svg" height="50" style="vertical-align: middle;">' . "\n" . 
 '   ' . '<span class="page-title" style="color: rgba(255, 211, 50, 1); vertical-align: middle;">' . 
'   ' . '&nbsp;' . $libraryName . '</span>' . "\n" . 
 '  </div>' . "\n" .
   '<div class="header-box-option">
	  <span class="header-box-label" onClick="expandAll()">Expand All</span>
    <span id="dot1" class="dot">&#9673</span>
  </div>' . 
 

  $fileStatsDropdown . "\n" . 
 '</div>' . "\n";
   
 echo $pageHeader;

$arrowIconId = 0;

for ($r = 0; $r <= $maxRootIndex; $r++) {
  // Output content every time we loop back around to the next rootIndex.
  if ($r > 0 || ($objIndex == (count($directoryObjects_decoded['directories']) -1) && $tIndex == $thisTreeMaxIndex)) {
    $openDivs = (substr_count($htmlSectionOut, '<div'));
    $closeDivs = (substr_count($htmlSectionOut, '</div>'));
    $htmlSectionOut = $htmlSectionOut . "\n";
    if ($openDivs > $closeDivs) {
      $closeDivString = str_repeat('</div>' . "\n", ($openDivs - $closeDivs));
      $htmlSectionOut = $htmlSectionOut . "\n" . $closeDivString . "\n";
    }
    echo $htmlSectionOut;
    $htmlSectionOut = "";
  }

  $thisTree = array();
  foreach ($directoryObjects_decoded['directories'] as $objIndex => $thisObject) {
    $thisRootIndex = $thisObject['rootIndex'];
    if ($thisRootIndex == $r) {
      $thisTree[] = $thisObject['fullPath'];
    } 
  }   
  
  
  sort($thisTree);
  foreach ($thisTree as $tIndex => $branch) {
    $thisTreeMaxIndex = (count($thisTree) -1);
    $lastDepth = $thisDirectoryDepth;
    $leaves = jsonQuery($jsonString, 'fullPath', $branch);
    $thisFullPath = $leaves[0]['fullPath'];
    $thisDirectoryDepth = $leaves[0]['directoryDepth'];
    $thisDirectory = $leaves[0]['directory'];
    $thisBooksHere = $leaves[0]['bookFiles'];
    $subDirsHere = jsonQuery($jsonString, 'parentDirectory', $thisFullPath);
    $isLastTindex = false;

 
    if ($tIndex < $thisTreeMaxIndex) {
      $nextFullPath = $thisTree[($tIndex + 1)];
      $nextDirectoryDepth = (substr_count($nextFullPath, "/") -3);
    } else { $isLastTindex = true; }


    if ($thisDirectoryDepth <= $lastDepth && $thisDirectoryDepth > 0) { 
      $htmlSectionOut = $htmlSectionOut . "\n";
      $closeDivString = str_repeat('</div>' . "\n", ($lastDepth - $thisDirectoryDepth));
      $htmlSectionOut = $htmlSectionOut . "\n" . $closeDivString. "\n";
    }
    
    $validFilesExist = false;
    $countThisBooks = 0;
    $filteredBooksHere = array();
    if (! is_null($thisBooksHere) == 1) {
      foreach ($thisBooksHere as $fObject) {
        $thisFileType = pathinfo($fObject['fileName'], PATHINFO_EXTENSION);
        if ($fileTypeFilterEnabled == 1) { 
          if (in_array($thisFileType, $filteredFileTypes)) { 
            $filteredBooksHere[] = $fObject;
            $validFilesExist = true; 
            $countThisBooks++;
          }
        } else {
          $validFilesExist = true; 
          $countThisBooks++;
        }

        
      }
    } else { 
      $countThisBooks = 0;
    }


    if ($validFilesExist == true || count($subDirsHere) > 0) {
        $arrowIconId++;
        $htmlButtonOpen = "\n" . '<div></div>' . 
          '<span id="arrowIcon' . $arrowIconId . '" class="arrow-right"></span>&nbsp;' . '<button class="directory-button" onclick="flipArrow(arrowIcon' . $arrowIconId . ')">';

      $htmlSectionOut = $htmlSectionOut . "\n" . $htmlButtonOpen . basename($thisFullPath) . '</button>'. "\n";
      $divContentOpenDepth = $thisDirectoryDepth;
      $htmlSectionOut = $htmlSectionOut . '<div class="content">' . "\n";

    }

    if ($countThisBooks > 0 ) {
      $divContentOpenDepth = ($thisDirectoryDepth + 1);
      $htmlSectionOut = $htmlSectionOut . '<div style="display: grid; grid-template-columns: 50px 75px 75px auto; padding: 0px;" id="fileListing">' . "\n";

      if ($fileTypeFilterEnabled == 1) { 
        $validBooksHere = $filteredBooksHere;
      } else {
        $validBooksHere = $thisBooksHere;
      }
        
      foreach ($validBooksHere as $bhIndex => $bhItem) {
          if ($bhIndex < count($filteredBooksHere)-1) {
            $treeSymbol = '&boxvr;';
          } else {
            $treeSymbol = '&boxur;';
          }

          $thisFileType = pathinfo($bhItem['fileName'], PATHINFO_EXTENSION);
          $typeIndentLen = (8 - strlen($thisFileType));
          $typeIndent = str_repeat("&nbsp;", $typeIndentLen);
          $leftSpacingNum = (int)((8 - strlen($thisFileType)) / 2);
          $rightSpacingNum = (8 - strlen($thisFileType) - $leftSpacingNum);
          $leftSpacing = str_repeat('&nbsp;', $leftSpacingNum);
          $rightSpacing = str_repeat('&nbsp;', $rightSpacingNum);

          $thisBasename = substr(basename($bhItem['fileName']),0,( (strlen(basename($bhItem['fileName'])) - strlen('.' .  pathinfo(basename($bhItem['fileName']), PATHINFO_EXTENSION)))));
          $targetTab = str_replace('.','',(str_replace(' ','_', $thisBasename)));
          
          
          $bookLink = '<div>&nbsp;</div>' . "\n" .
            '<div>' . $treeSymbol . '<span class="fileType">' . $thisFileType . '</span>' . '</div>' . "\n" .
            '<div>' . '<span class="fileType">' . human_filesize($bhItem['fileSize'],0) . "</span>" . '</div>' . "\n" .
            '<div>' . "\n" . '<a class="linked-content" href="' . $bhItem['fileName'] . '" target="_' . $targetTab . '">' . 
             basename($bhItem['fileName']) . "</a>" . "\n" . '</div>' . "\n";

          $htmlSectionOut = $htmlSectionOut . "\n" . $bookLink;
         
        }
        $htmlSectionOut = $htmlSectionOut . "\n" . '</div>' . "\n"; //end file section
        if ($nextDirectoryDepth <= $thisDirectoryDepth) {
          $htmlSectionOut = $htmlSectionOut . "\n" . '</div>' . "\n";
        }
          
      } // end if book count > 0
  }
}

//  [Final output of leftover data after loops are complete.]
$openDivs = (substr_count($htmlSectionOut, '<div class')); 
$closeDivs = (substr_count($htmlSectionOut, '</div>'));
if ($openDivs > $closeDivs) {
  $closeDivString = str_repeat('</div>' . "\n", ($openDivs - $closeDivs));
  echo $htmlSectionOut . $closeDivString;
}

?>


<script>
var coll = document.getElementsByClassName("directory-button");
var i;

for (i = 0; i < coll.length; i++) {
  coll[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var content = this.nextElementSibling;
    if (content.style.display === "block") {
      content.style.display = "none";
    } else {
      content.style.display = "block";
    }
  });
}
</script>

<script>
function flipArrow(arrowIcon) {
  var a = arrowIcon.id;
  const element = document.getElementById(a);
   element.classList.toggle("arrow-down");
}
</script>

<script>
function expandAll() {
  var className = "directory-button";
    // Select all elements with the specified class
    const buttons = document.querySelectorAll('.' + className);

    // Loop through the selected buttons and simulate a click on each
    buttons.forEach(button => {
        button.click();
    });
}


</script>

</body>
</html> 