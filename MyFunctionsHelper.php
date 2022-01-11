<?php

    if(!function_exists('writeln'))
    {
        function writeln($msg)
        {
            echo $msg."\n";
        }
    }

    if(!function_exists('search_xml_field'))
    {
        function search_xml_field($array_xml, $buscar_campo)
        {
            $xml         = parseXMLToArray($array_xml);
            $valor_campo = NULL;
            foreach($xml as $campo => $valor)
            {
                if($campo == $buscar_campo)
                {
                    $valor_campo = trim($valor);
                    break;
                }
            }

            return $valor_campo;
        }
    }

    if(!function_exists('clean_polygon_coverage'))
    {
        function clean_polygon_coverage($poligono)
        {
            $poligono = str_replace('[{ "lat": ', '', $poligono);
            $poligono = str_replace('[{"lat":', '', $poligono);

            $poligono = str_replace(', "lng": ', ' ', $poligono);
            $poligono = str_replace(',"lng":', ' ', $poligono);

            $poligono = str_replace('},{ "lat": ', ',', $poligono);
            $poligono = str_replace('},{"lat":', ',', $poligono);

            $poligono = str_replace('}]', '', $poligono);

            $array = explode(",", $poligono);

            return $array;
        }
    }

    if(!function_exists('clean_polygon'))
    {
        function clean_polygon($poligono)
        {
            $eliminar_0 = '[{"lat":';
            $eliminar_1 = '},{"lat":';
            $eliminar_2 = ',"lng":';
            $eliminar_3 = '[{';
            $eliminar_4 = '}]';
            $eliminar_5 = '}';
            $eliminar_6 = '{';
            $poligono   = str_replace($eliminar_0, '', $poligono);
            $poligono   = str_replace($eliminar_1, ',', $poligono);
            $poligono   = str_replace($eliminar_2, ' ', $poligono);
            $poligono   = str_replace($eliminar_3, '', $poligono);
            $poligono   = str_replace($eliminar_4, '', $poligono);
            $poligono   = str_replace($eliminar_5, '', $poligono);
            $poligono   = str_replace($eliminar_6, '', $poligono);
            $array      = explode(",", $poligono);

            return $array;
        }
    }

    if(!function_exists('clean_coordinate'))
    {
        function clean_coordinate($poligono)
        {
            $poligono = str_replace('{', '[', $poligono);
            $poligono = str_replace('}', ']', $poligono);
            $poligono = str_replace('lat', '', $poligono);
            $poligono = str_replace('lng', '', $poligono);
            $poligono = str_replace('"":', '', $poligono);
            $poligono = str_replace('  ', '', $poligono);

            return $poligono;
        }
    }

    if(!function_exists('clean_point'))
    {
        //{-33.4500776,-70.563612}   =>   -33.4500776 -70.563612
        function clean_point($point)
        {
            $eliminar_0 = ',';
            $eliminar_1 = '{';
            $point      = str_replace($eliminar_0, ' ', $point);
            $point      = str_replace($eliminar_1, '', $point);
            $array      = explode("}", $point);

            return $array[0];
        }
    }
    if(!function_exists('pointStringToCoordinates'))
    {
        function pointStringToCoordinates($pointString)
        {
            $coordinates = explode(" ", $pointString);

            return [
                "x" => $coordinates[0],
                "y" => $coordinates[1],
            ];
        }
    }
    if(!function_exists('pointOnVertex'))
    {
        function pointOnVertex($point, $vertices)
        {
            foreach($vertices as $vertex)
            {
                if($point == $vertex)
                {
                    return TRUE;
                }
            }

        }
    }
    if(!function_exists('pointInPolygon'))
    {
        function pointInPolygon($point, $polygon, $pointOnVertex = TRUE)
        {
            $pointOnVertex = $pointOnVertex;

            // Transformar la cadena de coordenadas en matrices con valores "x" e "y"
            $point = pointStringToCoordinates($point);

            $vertices = [];
            foreach($polygon as $vertex)
            {
                $vertices[] = pointStringToCoordinates($vertex);
            }

            // Checar si el punto se encuentra exactamente en un vértice
            if($pointOnVertex == TRUE and pointOnVertex($point, $vertices) == TRUE)
            {
                return "vertex";
            }

            // Checar si el punto está adentro del poligono o en el borde
            $intersections  = 0;
            $vertices_count = count($vertices);

            for($i = 1; $i < $vertices_count; $i++)
            {
                $vertex1 = $vertices[$i - 1];
                $vertex2 = $vertices[$i];
                if($vertex1['y'] == $vertex2['y'] and $vertex1['y'] == $point['y'] and $point['x'] > min($vertex1['x'], $vertex2['x']) and $point['x'] < max($vertex1['x'], $vertex2['x']))
                { // Checar si el punto está en un segmento horizontal
                    return "boundary";
                }
                if($point['y'] > min($vertex1['y'], $vertex2['y']) and $point['y'] <= max($vertex1['y'], $vertex2['y']) and $point['x'] <= max($vertex1['x'], $vertex2['x']) and $vertex1['y'] != $vertex2['y'])
                {
                    $xinters = ($point['y'] - $vertex1['y']) * ($vertex2['x'] - $vertex1['x']) / ($vertex2['y'] - $vertex1['y']) + $vertex1['x'];
                    if($xinters == $point['x'])
                    { // Checar si el punto está en un segmento (otro que horizontal)
                        return "boundary";
                    }
                    if($vertex1['x'] == $vertex2['x'] || $point['x'] <= $xinters)
                    {
                        $intersections++;
                    }
                }
            }
            // Si el número de intersecciones es impar, el punto está dentro del poligono.
            if($intersections % 2 != 0)
            {
                return "inside";
            }
            else
            {
                return "outside";
            }
        }
    }

    //}
    if(!function_exists('is_in_polygon'))
    {
        function is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)
        {
            $i = $j = $c = 0;
            for($i = 0, $j = $points_polygon; $i < $points_polygon; $j = $i++)
            {
                if((($vertices_y[$i] > $latitude_y != ($vertices_y[$j] > $latitude_y)) && ($longitude_x < ($vertices_x[$j] - $vertices_x[$i]) * ($latitude_y - $vertices_y[$i]) / ($vertices_y[$j] - $vertices_y[$i]) + $vertices_x[$i])))
                {
                    $c = !$c;
                }
            }

            return $c;
        }
    }

    if(!function_exists('is_in_polygon2'))
    {
        function is_in_polygon2($longitude_x, $latitude_y, $polygon)
        {
            $i              = $j = $c = 0;
            $points_polygon = count($polygon) - 1;
            for($i = 0, $j = $points_polygon; $i < $points_polygon; $j = $i++)
            {
                if((($polygon[$i]->lat > $latitude_y != ($polygon[$j]->lat > $latitude_y)) && ($longitude_x < ($polygon[$j]->lng - $polygon[$i]->lng) * ($latitude_y - $polygon[$i]->lat) / ($polygon[$j]->lat - $polygon[$i]->lat) + $polygon[$i]->lng)))
                {
                    $c = !$c;
                }
            }

            return $c;
        }
    }

    if(!function_exists('num_format'))
    {
        function num_format($num, $length = 7)
        {
            if(is_integer($num))
            {
                $val = $num;
            }
            else
            {
                $val = count($num);
            }

            return str_pad(price_format($val), $length, '.', STR_PAD_LEFT);
        }
    }

    if(!function_exists('price_format'))
    {

        function price_format($precio)
        {
            if($precio == "" or is_null($precio))
            {
                return "S/I";
            }
            elseif(!empty($precio))
            {
                return number_format($precio, 0, '', '.');
            }
            else
            {
                return $precio;
            }
        }
    }


    if(!function_exists('price_clear'))
    {
        function price_clear($price)
        {
            return str_replace([
                '.',
                ',',
                '-',
            ], '', $price);
        }
    }

    if(!function_exists('price_decimal'))
    {
        function price_decimal($price)
        {
            return str_replace([
                '.',
                ',',
                '-',
            ], '.', $price);
        }
    }

    if(!function_exists('format_date'))
    {
        function format_date($fecha)
        {
            return date('d/m/Y H:i:s', strtotime($fecha));
        }
    }


    if(!function_exists("_seo"))
    {

        function _seo($texto = NULL)
        {
            if(is_null($texto))
            {
                return "";
            }
            else
            {
                return strtolower(str_replace([
                    ' ',
                    ',',
                    '.',
                    '&',
                    '#',
                    '!',
                    '(',
                    ')',
                    'ñ',
                    '+',
                    '_',
                    '/',
                    '\\',
                ], '-', $texto));
            }
        }
    }

    if(!function_exists('_img'))
    {
        function _img($txt = "Sin Información", $w = 640, $h = 480)
        {
            return "https://placeholdit.imgix.net/~text?txtsize=60&txt=".urlencode($txt)."&w=".$w."&h=".$h;
        }
    }

    if(!function_exists('nbs'))
    {
        function nbs($num = 1)
        {
            return str_repeat("&nbsp;", $num);
        }
    }


    if(!function_exists('ConvertToCircle'))
    {

        function ConvertToCircle($latitude, $longitude, $radio = 300, $up = 1)
        {
            /// convert coordinates to radians
            $lat1  = deg2rad($latitude);
            $long1 = deg2rad($longitude);
            $d_rad = $radio / 6378137;

            $coordinatesList = "";
            /// loop through the array and write path linestrings
            for($i = 0; $i <= 360; $i += $up)
            {
                $radial   = deg2rad($i);
                $lat_rad  = asin(sin($lat1) * cos($d_rad) + cos($lat1) * sin($d_rad) * cos($radial));
                $dlon_rad = atan2(sin($radial) * sin($d_rad) * cos($lat1), cos($d_rad) - sin($lat1) * sin($lat_rad));
                $lon_rad  = fmod(($long1 + $dlon_rad + M_PI), 2 * M_PI) - M_PI;
                //$coordinatesList .= '{"lat":"'.rad2deg($lat_rad).',0"'.',"lng":"'.rad2deg($lon_rad).'"},';
                $coordinatesList .= '{"lat":'.rad2deg($lat_rad).',"lng":'.rad2deg($lon_rad).'},';
                // $coordinatesList .= rad2deg($lon_rad).",".rad2deg($lat_rad).",0 ";
            }

            return substr($coordinatesList, 0, -1);
        }
    }


    if(!function_exists('ConvertToC'))
    {

        function ConvertToC($latitude, $longitude, $radio = 300)
        {
            // convert coordinates to radians
            $lat1  = deg2rad($latitude);
            $long1 = deg2rad($longitude);
            $d_rad = $radio / 6378137;

            $coordinatesList = "";
            // loop through the array and write path linestrings
            for($i = 0; $i <= 360; $i += 90)
            {
                $radial          = deg2rad($i);
                $lat_rad         = asin(sin($lat1) * cos($d_rad) + cos($lat1) * sin($d_rad) * cos($radial));
                $dlon_rad        = atan2(sin($radial) * sin($d_rad) * cos($lat1), cos($d_rad) - sin($lat1) * sin($lat_rad));
                $lon_rad         = fmod(($long1 + $dlon_rad + M_PI), 2 * M_PI) - M_PI;
                $coordinatesList .= '{"lat":"'.rad2deg($lat_rad).',0"'.',"lng":"'.rad2deg($lon_rad).'"},';
                // $coordinatesList .= rad2deg($lon_rad).",".rad2deg($lat_rad).",0 ";
            }

            return substr($coordinatesList, 0, -1);
        }
    }

    if(!function_exists('ConvertToSquare'))
    {

        function ConvertToSquare($latitude, $longitude, $radio = 300)
        {
            // convert coordinates to radians
            $lat1  = deg2rad($latitude);
            $long1 = deg2rad($longitude);
            $d_rad = $radio / 6378137;

            $coordinatesList = "";
            // loop through the array and write path linestrings
            for($i = 0; $i <= 360; $i += 45)
            {
                ///
                /// Se omiten los siguientes puntos para darle la forma de cuadrado
                ///
                if($i == 0 || $i == 90 || $i == 180 || $i == 270 || $i == 360)
                {
                    continue;
                }
                else
                {
                    $radial          = deg2rad($i);
                    $lat_rad         = asin(sin($lat1) * cos($d_rad) + cos($lat1) * sin($d_rad) * cos($radial));
                    $dlon_rad        = atan2(sin($radial) * sin($d_rad) * cos($lat1), cos($d_rad) - sin($lat1) * sin($lat_rad));
                    $lon_rad         = fmod(($long1 + $dlon_rad + M_PI), 2 * M_PI) - M_PI;
                    $coordinatesList .= '{"lat":"'.rad2deg($lat_rad).'", "lng":"'.rad2deg($lon_rad).'"},';
                    ///$coordinatesList .= '{"lat":"'.rad2deg($lat_rad).',0"'.',"lng":"'.rad2deg($lon_rad).'"},';
                    ///$coordinatesList .= rad2deg($lon_rad).",".rad2deg($lat_rad).",0 ";
                }
            }

            return substr($coordinatesList, 0, -1);
        }
    }

    if(!function_exists('create_guid'))
    {
        function create_guid()
        {
            return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x', mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000, mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff));
        }
    }

    if(!function_exists('check_status_truck'))
    {
        function check_status_truck($status)
        {

            $state                           = new \stdClass();
            $state                           = new \stdClass();
            $state->api_polygon_color        = env('MAP_GEOFENCE_COLOR_CREATE');
            $state->api_polygon_color_border = env('MAP_GEOFENCE_COLOR_BORDER');
            $state->api_polygon_color_tag    = env('MAP_GEOFENCE_COLOR_TAG');
            $state->exits                    = TRUE;
            /**
             *
             * Mapa de estados en Commands
             *
             * ISV: In-service
             * LDS: Loading Started
             * LDC: Loading Complete
             * TJB: To Job
             * AJB: Arrive Job
             * POU: Pouring
             * WSH: Washing
             * TPL: To Plant
             * IYD: In Yard
             * OSV: Out of Service
             * DRV: Driver ACK
             *
             */
            switch(strtoupper(trim($status)))
            {
                case 'ISV':
                    {
                        $state->api_polygon_color        = "#d5ec15";
                        $state->api_polygon_color_border = "#d5ec15";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "En Servicio";

                        break;
                    }
                case 'LDS':
                    {
                        $state->api_polygon_color        = "#d5ec15";
                        $state->api_polygon_color_border = "#d5ec15";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "Carga Iniciada";


                        break;
                    }

                case 'LDC':
                    {
                        $state->api_polygon_color        = "#d5ec15";
                        $state->api_polygon_color_border = "#d5ec15";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "Carga Completada";

                        break;
                    }
                case 'TJB':
                    {
                        $state->api_polygon_color        = "#d5ec15";
                        $state->api_polygon_color_border = "#d5ec15";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "A Obra";

                        break;
                    }


                case 'AJB':
                    {
                        $state->api_polygon_color        = "#d5ec15";
                        $state->api_polygon_color_border = "#d5ec15";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "En Obra";

                        break;
                    }

                case 'POU':
                    {
                        $state->api_polygon_color        = "#d5ec15";
                        $state->api_polygon_color_border = "#d5ec15";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "En Obra";

                        break;
                    }
                case 'WSH':
                    {
                        $state->api_polygon_color        = "#d5ec15";
                        $state->api_polygon_color_border = "#d5ec15";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "En Obra";

                        break;
                    }
                case 'TPL':
                    {
                        $state->api_polygon_color        = '#22e20e';
                        $state->api_polygon_color_border = "#22e20e";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "En Obra";

                        break;
                    }
                case 'IYD':
                    {
                        $state->api_polygon_color        = "#d5ec15";
                        $state->api_polygon_color_border = "#d5ec15";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "En Obra";

                        break;
                    }
                case 'OSV':
                    {
                        $state->api_polygon_color        = "#d5ec15";
                        $state->api_polygon_color_border = "#d5ec15";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "En Obra";

                        break;
                    }
                case 'DRV':
                    {
                        $state->api_polygon_color        = "#d5ec15";
                        $state->api_polygon_color_border = "#d5ec15";
                        $state->api_polygon_color_tag    = "#1521ea";
                        $status->sig                     = "En Obra";

                        break;
                    }

                default:
                    {
                        $state->exits = FALSE;
                        break;
                    }
            }
        }

        if(!function_exists('gps_DMStoDD'))
        {
            function gps_DMStoDD($deg, $min, $sec)
            {

                // Converting DMS ( Degrees / minutes / seconds ) to decimal format
                return $deg + ((($min * 60) + ($sec)) / 3600);
            }
        }
        if(!function_exists('gps_DDtoDMS'))
        {
            function gps_DDtoDMS($dec)
            {
                // Converts decimal format to DMS ( Degrees / minutes / seconds )
                $vars   = explode(".", $dec);
                $deg    = $vars[0];
                $tempma = "0.".$vars[1];

                $tempma = $tempma * 3600;
                $min    = floor($tempma / 60);
                $sec    = $tempma - ($min * 60);

                return [
                    "deg" => $deg,
                    "min" => $min,
                    "sec" => $sec,
                ];
            }
        }

        if(!function_exists('gps_DECtoDMS'))
        {

            function gps_DECtoDMS($latitude, $longitude)
            {
                $latitudeDirection  = $latitude < 0 ? 'S' : 'N';
                $longitudeDirection = $longitude < 0 ? 'W' : 'E';

                $latitudeNotation  = $latitude < 0 ? '-' : '';
                $longitudeNotation = $longitude < 0 ? '-' : '';

                $latitudeInDegrees  = floor(abs($latitude));
                $longitudeInDegrees = floor(abs($longitude));

                $latitudeDecimal  = abs($latitude) - $latitudeInDegrees;
                $longitudeDecimal = abs($longitude) - $longitudeInDegrees;

                $_precision       = 4;
                $latitudeMinutes  = round($latitudeDecimal * 60, $_precision);
                $longitudeMinutes = round($longitudeDecimal * 60, $_precision);

                $latitudeSeconds  = (isset(explode(".", $latitudeMinutes)[1]) ? explode(".", $latitudeMinutes)[1] : '');
                $longitudeSeconds = (isset(explode(".", $longitudeMinutes)[1]) ? explode(".", $longitudeMinutes)[1] : '');

                $latitudeMinutes  = (isset(explode(".", $latitudeMinutes)[0]) ? explode(".", $latitudeMinutes)[0] : '');
                $longitudeMinutes = (isset(explode(".", $longitudeMinutes)[0]) ? explode(".", $longitudeMinutes)[0] : '');

                if(strlen($latitudeInDegrees) < 2)
                {
                    $latitudeInDegrees = '00'.$latitudeInDegrees;
                }
                elseif(strlen($latitudeInDegrees) < 3)
                {
                    $latitudeInDegrees = '0'.$latitudeInDegrees;
                }

                if(strlen($longitudeInDegrees) < 2)
                {
                    $longitudeInDegrees = '00'.$longitudeInDegrees;
                }
                elseif(strlen($longitudeInDegrees) < 3)
                {
                    $longitudeInDegrees = '0'.$longitudeInDegrees;
                }


                if(strlen($latitudeMinutes) < 2)
                {
                    $latitudeMinutes = '0'.$latitudeMinutes;
                }

                if(strlen($longitudeMinutes) < 2)
                {
                    $longitudeMinutes = '0'.$longitudeMinutes;
                }


                /**
                 * Seconds
                 */
                if(strlen($latitudeSeconds) < 1)
                {
                    $latitudeSeconds = '0000';
                }
                elseif(strlen($latitudeSeconds) < 2)
                {
                    $latitudeSeconds = '000'.$latitudeSeconds;
                }
                elseif(strlen($latitudeSeconds) < 3)
                {
                    $latitudeSeconds = '00'.$latitudeSeconds;
                }
                elseif(strlen($latitudeSeconds) < 4)
                {
                    $latitudeSeconds = '0'.$latitudeSeconds;
                }

                if(strlen($longitudeSeconds) < 1)
                {
                    $longitudeSeconds = '0000';
                }
                elseif(strlen($longitudeSeconds) < 2)
                {
                    $longitudeSeconds = '000'.$longitudeSeconds;
                }
                elseif(strlen($longitudeSeconds) < 3)
                {
                    $longitudeSeconds = '00'.$longitudeSeconds;
                }
                elseif(strlen($longitudeSeconds) < 4)
                {
                    $longitudeSeconds = '0'.$longitudeSeconds;
                }


                return [
                    'latitude'  => [
                        'notation'  => $latitudeNotation,
                        'inDegrees' => $latitudeInDegrees,
                        'minutes'   => $latitudeMinutes,
                        'seconds'   => $latitudeSeconds,
                        'direction' => $latitudeDirection,
                        ///'latHex'    => strToHex($latitude),
                        ///'latDmsHex' => strToHex($latitudeInDegrees.$latitudeMinutes.'.'.$latitudeSeconds),
                    ],
                    'longitude' => [
                        'notation'  => $longitudeNotation,
                        'inDegrees' => $longitudeInDegrees,
                        'minutes'   => $longitudeMinutes,
                        'seconds'   => $longitudeSeconds,
                        'direction' => $longitudeDirection,
                        ///'logHex'    => strToHex($longitude),
                        ///'logDmsHex' => strToHex($longitudeInDegrees.$longitudeMinutes.'.'.$longitudeSeconds),
                    ],

                ];
            }
        }
    }

    if(!function_exists('strToHex'))
    {
        function strToHex($string)
        {
            $hex = '';
            for($i = 0; $i < strlen($string); $i++)
            {
                $hex .= dechex(ord($string[$i]));
            }

            return $hex;
        }
    }

    if(!function_exists('hexToStr'))
    {
        function hexToStr($hex)
        {
            $string = '';
            for($i = 0; $i < strlen($hex) - 1; $i += 2)
            {
                $string .= chr(hexdec($hex[$i].$hex[$i + 1]));
            }

            return $string;
        }
    }


    if(!function_exists('parseXMLToArray'))
    {
        function parseXMLToArray($text)
        {
            $arr = [];
            try
            {
                $text = stripInvalidXml($text);
                $xml  = new \SimpleXMLElement($text);
                foreach($xml as $key => $value)
                {
                    if(is_array($value))
                    {
                        continue;
                    }
                    $arr[htmlentities($key)] = htmlentities($value);
                }
            }
            catch(Exception $e)
            {
                $arr = parseInvalidXMLToArray($text);
            }

            return $arr;
        }
    }


    if(!function_exists('parseInvalidXMLToArray'))
    {
        function parseInvalidXMLToArray($text)
        {
            $prefix = '_';
            $arr    = [];
            try
            {
                $text = preg_replace('/<(\/?)([^<>]+)>/', '<$1'.$prefix.'$2>', $text);
                $xml  = new \SimpleXMLElement($text);
                foreach($xml as $key => $value)
                {
                    if(is_array($value))
                    {
                        continue;
                    }

                    $key = ltrim($key, $prefix);

                    $arr[htmlentities($key)] = htmlentities($value);
                }
            }
            catch(Exception $e)
            {
            }

            return $arr;
        }
    }
    if(!function_exists('stripInvalidXml'))
    {
        function stripInvalidXml($value)
        {
            $ret = "";
            if(empty($value))
            {
                return $ret;
            }

            $length = strlen($value);
            for($i = 0; $i < $length; $i++)
            {
                $current = ord($value[$i]);
                //$current = ord($value{$i});
                //$current = ord($value.$i);
                if(($current == 0x9) || ($current == 0xA) || ($current == 0xD) || (($current >= 0x20) && ($current <= 0xD7FF)) || (($current >= 0xE000) && ($current <= 0xFFFD)) || (($current >= 0x10000) && ($current <= 0x10FFFF)))
                {
                    $ret .= chr($current);
                }
                else
                {
                    $ret .= " ";
                }
            }

            return $ret;
        }
    }

    if(!function_exists('stateNameTruck'))
    {
        function stateNameTruck($id)
        {
            $name = '';

            switch($id)
            {
                case 1:
                    {
                        $name = 'Cargando';
                        break;
                    }
                case 2:
                    {
                        $name = 'T. Cargando';
                        break;
                    }
                case 3:
                    {
                        $name = 'A Obra';
                        break;
                    }
                default:
                    {
                        $name = 'S/I';
                        break;
                    }
            }

            return $name;
        }
    }

    if(!function_exists('gen_polygon_text'))
    {
        function gen_polygon_text($items)
        {
            $cor_text = NULL;

            if(empty($items))
            {
                return $cor_text;
            }

            foreach($items as $item)
            {
                $cor_text .= floatval($item['lat']).' '.floatval($item['lng']).',';
            }

            if($item['lat'] != $items['0']['lat'] || $item['lng'] != $items['0']['lng'])
            {
                $cor_text .= $items['0']['lat'].' '.$items['0']['lng'];
            }
            else
            {
                $cor_text = substr($cor_text, 0, -1);
            }

            return $cor_text;
        }
    }


    if(!function_exists('diffDate'))
    {
        function diffDate($fecha_i, $fecha_f)
        {
            $fecha_one = new DateTime($fecha_i);
            $fecha_two = new DateTime($fecha_f);
            return $fecha_one->diff($fecha_two);
        }
    }

    if(!function_exists('diffMinutes'))
    {
        function diffMinutes($fecha_i, $fecha_f)
        {
            $minutos = (strtotime($fecha_i) - strtotime($fecha_f)) / 60;
            $minutos = abs($minutos);
            $minutos = floor($minutos);

            return $minutos;
        }
    }


    if(!function_exists('diffSeconds'))
    {
        function diffSeconds($fecha_i, $fecha_f)
        {
            $minutos = (strtotime($fecha_i) - strtotime($fecha_f)) / 60 / 60;
            $minutos = abs($minutos);
            $minutos = floor($minutos);

            return $minutos;
        }
    }

    if(!function_exists('odometerConvert'))
    {
        function odometerConvert($mts = "")
        {
            if($mts == '' or is_null($mts))
            {
                return "S/I";
            }
            else
            {
                return price_format(substr($mts, 0, -3));
            }
        }
    }
    if(!function_exists("georeferenceBy"))
    {
        function georeferenceBy($id)
        {
            $msg = [
                0 => "Ninguno",
                1 => "Ficha de Obra",
                2 => "Cache Base de datos",
                3 => "Google",
                4 => "App a Bordo",
            ];

            return $msg[$id];
        }
    }

    if(!function_exists("replaceNameExcel"))
    {
        function excelNameCorrection($name)
        {
            return str_replace(" ", "_", str_replace(":", "-", $name));
        }
    }

    if(!function_exists("operatorMobil"))
    {
        function operatorMobil($operator = NULL)
        {
            $name = "S/I";
            if($operator == '73001')
            {
                $name = "ENTEL";
            }
            elseif($operator == '73002')
            {
                $name = "MOVISTAR";
            }
            elseif($operator == '73003')
            {
                $name = "CLARO";
            }
            return $name;
        }

    }