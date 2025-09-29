<div id="addGameIntoStreekModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><b>All Streeks</h4>
            </div>
            <div class="modal-body">
                <div class="box-body">
                    {{ Form::open(['url' => route('Games.assign.game.streeks'), 'method' => 'POST', 'id' => 'addGameIntoStreek']) }}
                    <input type="hidden" name="game_id" value="{{ $gameId }}">
                    <div class="row">
                        <div class="col-md-12">
                            @if($streeks->isNotEmpty())
                            @foreach($streeks as $streek)
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="streek_ids[]" value="{{ $streek->id }}">
                                    {{ $streek->name }}
                                </label>
                            </div>
                            @endforeach
                            @else
                            <p>No available Streeks found.</p>
                            @endif
                        </div>
                    </div>
                    <span id="streek-error" class="text-danger" style="display:none;">Please select at least one streek.</span>
                </div>
                <div class="mws-button-row">
                    <input type="button" value="{{ trans('Save') }}" onclick="addGame();"
                        class="btn btn-danger addGame">

                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>

</div>