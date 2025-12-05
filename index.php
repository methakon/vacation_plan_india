
<?php
defined( '_VALID_MOS' ) or die( 'Restricted access' );
// needed to seperate the ISO number from the language file constant _ISO
$iso = explode( '=', _ISO );
// xml prolog
echo '<?xml version="1.0" encoding="'. $iso[1] .'"?' .'>';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?php mosShowHead(); ?>
<?php
if ( $my->id ) {
  initEditor();
}
?>
<meta http-equiv="Content-Type" content="text/html; <?php echo _ISO; ?>" />
<link href="<?php echo $mosConfig_live_site; ?>/templates/vacation_plan_india/css/template_css.css" rel="stylesheet" type="text/css" />
 

<meta http-equiv="Content-Type" content="text/html; <?php echo _ISO; ?>" />



<link href="css/template_css.css" rel="stylesheet" type="text/css" />
</head>

<body>
<div align="center" class="containerdiv" >
	<div id="content_border">
            <table width="900" border="0" cellpadding="0" cellspacing="0" class="maintable">
              <tr>
                <td colspan="2" id="logotd" align="center">
                        
                </td>
              </tr>
              <tr>
                <td colspan="2" id="menubartd" >
                        <?php
                              if( mosCountModules( 'top' ) > 0 ) 
                              {
                                mosLoadModules( 'top', -2 );
                              }
                        ?>        </td>
              </tr>
              <tr>
                <td width="200" id="sideleftbar">
                    <?php
                      if( mosCountModules( 'left' ) > 0 ) {
                        mosLoadModules( 'left', -2 );
                      }
                    ?>        </td>
                <td width="700" valign="top">
                        <table width="700" border="0" cellpadding="0" cellspacing="0">
                          <tr id="contenttop">
                            <td id="centermenubar">
                                <?php
                                                 if( mosCountModules( 'user1' ) > 0 )
                                                  {
                                                    mosLoadModules( 'user1', -2 );
                                                    }
                                 ?>                    </td>
                            <td id="limageholder" align="center">
                                <?php
                                                 if( mosCountModules( 'advrt1' ) > 0 )
                                                  {
                                                    mosLoadModules( 'advrt1', -2 );
                                                    }
                                 ?>                    </td>
                          </tr>
                          <tr>
                            <td colspan="2" id="centerbody">
                                <?php
                                                 if( mosCountModules( 'user2' ) > 0 )
                                                  {
                                                    mosLoadModules( 'user2', -2 );
                                                    }
                                 ?>                    </td>
                            </tr>
                        </table>        </td>
              </tr>
              <tr>
                <td colspan="2" id="bottom">
                    <?php
                                                 if( mosCountModules( 'bottom' ) > 0 )
                                                  {
                                                    mosLoadModules( 'bottom', -2 );
                                                    }
                                 ?>        </td>
              </tr>
              <tr>
                <td colspan="2" id="footer"  >
                    <?php
                                                 if( mosCountModules( 'footer' ) > 0 )
                                                  {
                                                    mosLoadModules( 'footer', -2 );
                                                    }
                                 ?>        </td>
              </tr>
            </table>
        </div>
</div>

</body>
</html>