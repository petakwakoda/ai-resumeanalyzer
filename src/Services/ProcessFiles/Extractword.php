<?php
namespace App\Services\Processfiles;

use App\Services\Processfiles\Processfile;
use PhpOffice\PhpWord\IOFactory;

   class Extractword implements ProcessFile
   {

        public function extract($file)
        {

            $phpWord = IOFactory::load($file, 'Word2007');
            $text = '';
            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    if ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                        foreach ($element->getElements() as $textElement) {
                            if ($textElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                $text .= $textElement->getText() . ' ';
                            }
                        }
                    } elseif ($element instanceof \PhpOffice\PhpWord\Element\Text) {
                        $text .= $element->getText() . ' ';
                    }
                    
                }
            }

            return $text;
        }

 }