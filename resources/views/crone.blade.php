<!-- <script src="https://cdn.socket.io/4.5.0/socket.io.min.js" integrity="sha384-7EyYLQZgWBi67fBtVxw60/OWl1kjsfrPFcaU0pp0nAh+i8FD068QogUvg85Ewy1k" crossorigin="anonymous"></script> 
<script>
var socket = io.connect("http://192.168.1.93:17150")
</script>


@if(!empty($release_game[0]))
    @foreach($release_game as $game_id)
    <script>
        var game_id = "{{$game_id}}";
        socket.emit("releaseGame", game_id);
    </script>
    @endforeach
@endif



@if(!empty($game_locked[0]))
    @foreach($game_locked as $game_id)
    <script>
        var game_id = "{{$game_id}}";
        socket.emit("gameLocked", game_id);
        
    </script>
    @endforeach
@endif -->