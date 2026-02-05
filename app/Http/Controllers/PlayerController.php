<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Player;
use XMLReader;

class PlayerController extends Controller
{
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
    public function edit_player(Request $request, $id)
    {
        $data = Player::find($id);

        $data->p_name = $request->p_name;
        $data->p_school = $request->p_school;
        $data->t_id = $request->t_id;

        $data->save();

        return redirect()->back();
    }
    public function delete_player(Request $request, $tournamentId)
    {
        Player::where('id', $request->player_id)
            ->where('t_id', $tournamentId)
            ->delete();

        return redirect()->back()->with('success', 'Player deleted');
    }
    public function show_Players()
    {
        $players = DB::table('players')->get();

        return view('Tournament', compact('players'));
    }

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