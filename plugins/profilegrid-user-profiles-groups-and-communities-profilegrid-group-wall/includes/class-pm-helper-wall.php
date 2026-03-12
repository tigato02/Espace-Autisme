<?php
class PM_Helper_WALL{
    
        public function get_sanitized_fields($identifier,$field,$value)
        {
                switch($identifier)
                {
                    case 'WALL':
                        $sanitized_value =  $this->get_sanitized_wall_field($field,$value);
                        break;
                    default:
                        $sanitized_value = $value;
                        break;

                }
                return $sanitized_value;
        }
        
        public function get_sanitized_wall_field($field,$value)
        {
            
            switch($field)
		{
			
			case 'wall_description':
                            
				$value = wp_kses_post($value);
                            
				break;
                        case 'pm_accessible_groups':
                            
                                $value = $value;
                                break;
			 default:
				$value = sanitize_text_field($value);
                             break;
					
		}
		return $value;	
        }
        
}
?>