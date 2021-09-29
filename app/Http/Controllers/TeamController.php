<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeamRequest;
use App\Models\Team;
use App\Models\User;
use App\Traits\AttachTrait;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    use AttachTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('team.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('team.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TeamRequest $request)
    {
        $teams = new Team($request->validated());

        $teams->save();

        return redirect()->route('teams.index')->withStatus('Team was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function show(Team $team)
    {
        return view('team.show', compact('team'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function edit(Team $team)
    {
        return view('team.edit', compact('team'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function update(TeamRequest $request, Team $team)
    {
        $team->fill($request->validated());
        
        $team->save();

        return redirect()->route('teams.index')->withStatus('Team was updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function destroy(Team $team)
    {
        $team->delete();

        return redirect()->route('teams.index')->withStatus('Team was deleted!');
    }

    public function attachUserForm(Team $team)
    {
        $attachedUsers = $team->users->pluck('id');

        $users = User::whereNotIn('id', $attachedUsers)->whereDoesntHave('team')->get()->except(1);

        return view('team.attach.user', compact('team', 'users'));
    }

    public function attachUserStore(Request $request, Team $team)
    {
        $this->attach($request, $team, 'user', 'multiple');

        return $request->submit == 'Add Another' 
            ? redirect()->route('teams.attachUserForm', $team->id)->withStatus('The user was attached to the team.')
            : redirect()->route('teams.show', compact('team'))->withStatus('The user was attached to the team.');
    }

    public function detachUser(Team $team, User $user)
    {
        $this->detach($team, $user);

        return redirect()->route('teams.show', compact('team'))
            ->withStatus('The user was detached to the team.');
    }
}
