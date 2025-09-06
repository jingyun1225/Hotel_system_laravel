<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Services\Rooms\RoomFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::paginate(10);
        return view('listRoom', compact('rooms'));
    }

    private function getRoomMap()
    {
        $roomFactory = new RoomFactory();
        return $roomFactory->getMap();
    }

    public function create()
    {
        return view('addRoom', [
            'roomMap' => $this->getRoomMap(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'roomName' => 'required|string|max:50',
            'roomType' => 'required|in:Single,Double,Deluxe,Suite',
            'roomDes'  => 'required|max:500',
            'status'   => 'required|in:available,booked,maintenance',
            'roomImg'  => 'nullable|image|max:10240',
        ]);

        $roomFac = new RoomFactory();
        $newRoom = $roomFac->createRoom($request->input('roomType'));
        $rooms = $request->only(['roomName','roomDes','status']);
        $rooms['roomType'] = $newRoom->getType();
        $rooms['price']    = $newRoom->getPrice();
        $rooms['capacity'] = $newRoom->getCapacity();
        
        if ($request->hasFile('roomImg')) {
            $rooms['roomImg'] = $request->file('roomImg')->store('room_image', 'public');
        }

        Room::create($rooms);
        return redirect()->route('rooms.index')->with('success', 'Room added successfully! Ready for customers to book.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Room $room)
    {
        //
    }

    public function edit(Request $request, $id)
    {
        $room = Room::findOrFail($id);
        $page = $request->input('page', 1);
        return view('editRoom', [
            'room' => $room,
            'roomMap' => $this->getRoomMap(),
            'page' => $page,
        ]);
    }

    public function update(Request $request, Room $room)
    {
        $page = $request->input('page', 1);
        $request->validate([
            'roomName' => 'required|string|max:50',
            'roomType' => 'required|in:Single,Double,Deluxe,Suite',
            'roomDes'  => 'required|max:500',
            'status'   => 'required|in:available,booked,maintenance',
            'roomImg'  => 'nullable|image|max:10240',
            'price' => 'nullable|numeric|min:0',
            'capacity' => 'nullable|integer|min:1',
        ]);

        $roomFac = new RoomFactory();
        $updatedRoom = $roomFac->createRoom($request->input('roomType'));

        $data = $request->only(['roomName','roomDes','status']);
        $data['roomType'] = $updatedRoom->getType();
        $data['price']    = $request->input('price', $updatedRoom->getPrice());
        $data['capacity'] = $request->input('capacity', $updatedRoom->getCapacity());

        if ($request->hasFile('roomImg')) {
            if ($room->roomImg) {
                Storage::disk('public')->delete($room->roomImg);
            }
            $data['roomImg'] = $request->file('roomImg')->store('room_image', 'public');
        } else {
            $data['roomImg'] = $room->roomImg;
        }

        $room->update($data);
        return redirect()->route('rooms.index', ['page' => $page])->with('success', 'Room updated successfully!');
    }

    public function destroy(Request $request, Room $room)
    {
        $page = $request->input('page', 1);
        if ($room->roomImg) {
            Storage::disk('public')->delete($room->roomImg);
        }
        $room->delete();
        $rooms = Room::paginate(10, ['*'], 'page', $page);
        if ($rooms->isEmpty() && $page > 1) {
            $page--;
        }

        return redirect()->route('rooms.index', ['page' => $page])->with('success', 'Room deleted successfully!');
    }

    public function changeStatus(Room $room, Request $request)
    {
        $room->status = $request->status;
        $room->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'status' => $room->status]);
        }

        return redirect()->back()->with('success', 'Room status updated successfully!');
    }
}
