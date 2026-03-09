<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Player;
use XMLReader;

class PlayerController extends Controller
{
    /*
    Add players to tournament 

    Check if request has an xml file, if so then it uses the file, else the given info in the request

    Gets player model and asigns given values to the model 
    Save data with given values and add player to the database
    */
    public function add_player(Request $request)
    {
        if ($request->hasFile('XMLfile')) {
            $file = $request->file('XMLfile');
            $this->readXML($file->getRealPath(), $request->t_id);
            return redirect()->back()->with('success', 'Players imported');
        }

        $data = new Player;

        $data->p_name = $request->p_name;
        $data->p_school = $request->p_school;
        $data->t_id = $request->t_id;

        $data->save();

        return redirect()->back();
    }
    /*
    Edit existing player in tournament with the new values

    Get player with matching id 
    Asign new data given to him from user
    Save data with given values and update player to the database
    */
    public function edit_player(Request $request, $id)
    {
        $data = Player::find($id);

        $data->p_name = $request->p_name;
        $data->p_school = $request->p_school;
        $data->t_id = $request->t_id;

        $data->save();

        return redirect()->back();
    }
    /*
    Delete player from tournament

    Get player from input field
    Check if player is in given tournament
    Delete player from tournament
    */
    public function delete_player(Request $request, $tournamentId)
    {
        Player::where('id', $request->player_id)
            ->where('t_id', $tournamentId)
            ->delete();

        return redirect()->back()->with('success', 'Player deleted');
    }
    /*
    Get everyplayer in tournament
    */
    public function show_Players()
    {
        $players = DB::table('players')->get();

        return view('Tournament', compact('players'));
    }

    /*
    Import players from xml file into tournament

    Open xml file using xmlreader
    Read through xml nodes until <aanmelding> is found
    Extract data in <aanmelding> node
    Combine name to a full name
    Add player data into batch array 
    If there are 100 players into batch array, add players to the tournament/database and continue to read where it left off

    If finished reading through, insert the players in batch array to the tournament/database and close reader
    */
    public function readXML($path, $t_id)
    {
        $batchSize = 100;
        $batchData = [];

        $reader = new XMLReader();
        $reader->open($path);

        while ($reader->read()) {
            if ($reader->nodeType === XMLReader::ELEMENT && $reader->name === 'aanmelding') {
                $aanmeldingXML = $reader->readOuterXml();

                $innerReader = new XMLReader();
                $innerReader->xml($aanmeldingXML);

                $aanmeldingData = [];
                while ($innerReader->read()) {
                    if ($innerReader->nodeType === XMLReader::ELEMENT && $innerReader->depth === 1) {
                        $field = $innerReader->name;
                        $innerReader->read();
                        $value = $innerReader->value;
                        $aanmeldingData[$field] = $value;
                    }
                }
                $batchData[] = [
                    'p_name' => trim(
                        ($aanmeldingData['spelervoornaam']) . ' ' .
                            ($aanmeldingData['spelertussenvoegsels']) . ' ' .
                            ($aanmeldingData['spelerachternaam'])
                    ),
                    'p_school' => $aanmeldingData['schoolnaam'],
                    't_id' => $t_id,
                ];

                if (count($batchData) >= $batchSize) {
                    DB::table('players')->insert($batchData);

                    $batchData = [];
                }
                $innerReader->close();
            }
        }

        if (!empty($batchData)) {
            DB::table('players')->insert($batchData);
        }
        $reader->close();
    }
}
?>