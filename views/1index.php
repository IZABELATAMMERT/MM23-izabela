<?php
// library code
class Job {
    public function task (){
        for ($i=0; $i<10; $i++){
            // complicated work something
            $logger->log("Task nr $i was completed");
        }
    }
}

class ConsoleLogger implements Logger {
    public function log($message){
        echo "$message\n";
    }
}

interface Logger {
    public function log($message);
}



// user code

class NothingLogger implements Logger{
    public function log($message) {
    }
}

class FileLoger  implements Logger{
    public function log($message) {
        $file = fopen("log.log", "a");
        fwrite($file, "$message\n");
        fclose($file);
    }
}

$job = new job();
$logger = new ConsoleLogge;
$job->task($logger);