<?

session_start();
      
error_reporting(1);
      
  if(mysql_connect('localhost','','')) {
    
    if(mysql_select_db('')) {
        
       mysql_query('SET NAMES UTF8');
        
    }
    else
    {
        
    
    }
    
  }
  else
  {
    
    
  }

?>