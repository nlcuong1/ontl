
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Nhập location</title>
<style type="text/css">
body {
  margin:0;
  color: #333;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 16px;
  font-style: normal;
  font-weight: 300;
}

h1 {
  text-align: center;
  font-weight:normal;
}

h2 {
  font-weight:normal;
  width:100%;
  float:left;
  margin: 20px 0  0px 0;
}

code {
  background-color: ghostWhite;
  border: 1px solid #DEDEDE;
  color: #444;
  padding: 0 3px;
}

label {
  width: 100px;
  float:left;
  text-align:right;
  margin:4px 10px 0 0;
}

label#geo_label
{
  width: auto;
  float: none;
}

p {
  width: 100%;
}
.gist {
  margin-top: 10px;
  font-size: 12px;
}

.ui-autocomplete-input, .input input {
  border: 1px solid #ccc; 
  font-size: 14px;
  width: 300px;
  height: 24px;
  margin-bottom: 5px;
  padding-top: 2px;
  border-radius: 5px;
}

textarea
{
  border-color: lightgray; 
  font-size: 14px;
  width: 600px;
  margin-bottom: 5px;
  padding-top: 2px;
}

.ui-autocomplete-input {
  border: 1px solid #DDD !important;
  padding-top: 0px !important;
}

.map-wrapper
{
  margin: 20px 10px 0 10px;
  height: 600px;
}

#map {
  border: 1px solid #DDD; 
  width:100%;
  height: 100%;
  margin: 10px 0 10px 0;
  -webkit-box-shadow: #AAA 0px 0px 15px;
}

#legend {
  font-size: 12px;
  font-style: italic;
}

.ui-menu .ui-menu-item a {
  font-size: 12px;
}

.input {
  float:left;  
}

.input-positioned
{
  padding: 35px 0 0 0;
}

.clearfix:after {
	content: ".";
	display: block;
	clear: both;
	visibility: hidden;
	line-height: 0;
	height: 0;
}
 
* html .clearfix {
	height: 1%;
}

</style>
<link rel="stylesheet" href="/common/bootstrap/css/bootstrap.min.css">
  <script src="http://maps.google.com/maps/api/js?sensor=false"></script>

  <script src="/common/jquery/jquery-1.9.0.min.js"></script>
  <script src="/common/jquery/jquery-ui.min.js"></script>
  <script src="/common/jquery/bootstrap3-typeahead.min.js"></script>


  <script src="/common/jquery/jquery.ui.addresspicker.js"></script>
  <script>
  $(function() {
    var addresspickerMap = $( "#addresspicker_map" ).addresspicker({
      regionBias: "vi",
	   componentsFilter: 'country:VN',
      updateCallback: showCallback,
	  autocomplete: 'bootstrap',
      mapOptions: {
        zoom: 6,
        center: new google.maps.LatLng( 14.058324 , 108.277199),
        scrollwheel: false,
        mapTypeId: google.maps.MapTypeId.ROADMAP
      },
      elements: {
        map:      "#map",
        lat:      "#lat",
        lng:      "#lng",
        street_number: '#street_number',
        route: '#route',
        locality: '#locality',
        administrative_area_level_2: '#administrative_area_level_2',
        administrative_area_level_1: '#administrative_area_level_1',
        country:  '#country',
        postal_code: '#postal_code',
        type:    '#type'
      }
    });

    var gmarker = addresspickerMap.addresspicker( "marker");
    gmarker.setVisible(true);
    addresspickerMap.addresspicker( "updatePosition");
	var url = jQuery.param($('#addresspicker_map').val()) + '&region=vi&components=country:VN';
  jQuery.ajax({
	url: "https://maps.googleapis.com/maps/api/geocode/json?address=" + url + "&sensor=false",
	type: "GET",
	success: function(data) {
	  map.setCenter(data.results[0].geometry.location);
      marker = new google.maps.Marker({
          map: map,
          position: data.results[0].geometry.location
      });
		$(window.opener.document).find('#inputvido').val(data.results[0].geometry.location.lat);
		$(window.opener.document).find('#inputkinhdo').val(data.results[0].geometry.location.lng);
	}
  });


    function showCallback(geocodeResult, parsedGeocodeResult){
		$(window.opener.document).find('#inputkinhdo').val(geocodeResult.geometry.location.B);
		$(window.opener.document).find('#inputvido').val(geocodeResult.geometry.location.k);
    }
    // Update zoom field
    var map = $("#addresspicker_map").addresspicker("map");
    google.maps.event.addListener(map, 'idle', function(){
      $('#zoom').val(map.getZoom());
    });

  });
  </script>
</head>
<body>
<?php 
	$address = "";
	if($_GET['ward']) {
		$address .= $_GET['ward'].', ';
	}
	if($_GET['district']) {
		$address .= $_GET['district'].', ';
	}
	if($_GET['province']) {
		$address .= $_GET['province'].', ';
	}

	$address .= "Việt Nam"
?>
<div class="demo">
  <div class='clearfix'>
    <div class='input input-positioned'>
      <label>Địa chỉ : </label> <input id="addresspicker_map"  value="<?php echo $address; ?>"/>   <br/>
      </div>

    <div class='map-wrapper'>
      <div id="map"></div>
    </div>
  </div>

</div><!-- End demo -->

</body>
</html>
