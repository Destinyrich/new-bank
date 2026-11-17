<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Generic list/create/edit/delete screens driven by config/admin_resources.php */
class ResourceController extends Controller
{
    private function cfg(string $key): array
    {
        $cfg = config("admin_resources.$key") ?? abort(404);
        if (! empty($cfg['super']) && ! Auth::guard('admin')->user()->is_super) {
            abort(403, 'Only a super administrator can do this.');
        }

        return $cfg + ['key' => $key];
    }

    public function index(string $resource)
    {
        $cfg = $this->cfg($resource);
        $q = $cfg['model']::query();
        if (! empty($cfg['with'])) {
            $q->with($cfg['with']);
        }
        $q->orderBy($cfg['order'] ?? 'id', ($cfg['order'] ?? null) ? 'asc' : 'desc');

        return view('admin.resource.index', ['cfg' => $cfg, 'rows' => $q->paginate(20)]);
    }

    public function create(string $resource)
    {
        $cfg = $this->cfg($resource);
        abort_if(! empty($cfg['no_create']), 404);

        return view('admin.resource.form', ['cfg' => $cfg, 'row' => new $cfg['model']()]);
    }

    public function store(Request $request, string $resource)
    {
        $cfg = $this->cfg($resource);
        abort_if(! empty($cfg['no_create']), 404);
        $cfg['model']::create($this->validated($request, $cfg, null));

        return redirect()->route('admin.resource.index', $resource)->with('success', ucfirst($cfg['singular']) . ' created.');
    }

    public function edit(string $resource, int $id)
    {
        $cfg = $this->cfg($resource);

        return view('admin.resource.form', ['cfg' => $cfg, 'row' => $cfg['model']::findOrFail($id)]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $row = $cfg['model']::findOrFail($id);
        $data = $this->validated($request, $cfg, $row);

        if ($resource === 'staff' && $row->id === Auth::guard('admin')->id()) {
            $data['is_super'] = true;   // nobody can demote or disable themselves and get locked out
            $data['status'] = true;
        }
        $row->update($data);

        return redirect()->route('admin.resource.index', $resource)->with('success', ucfirst($cfg['singular']) . ' updated.');
    }

    public function destroy(string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        abort_if(! empty($cfg['no_delete']), 404);
        $row = $cfg['model']::findOrFail($id);

        if ($resource === 'staff' && $row->id === Auth::guard('admin')->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        try {
            $row->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'This ' . $cfg['singular'] . ' is already used by customer records. Deactivate it instead of deleting it.');
        }

        return back()->with('success', ucfirst($cfg['singular']) . ' deleted.');
    }

    private function validated(Request $request, array $cfg, $row): array
    {
        $rules = [];
        foreach ($cfg['fields'] as $name => $f) {
            if ($f['type'] === 'checkbox') {
                continue;
            }
            $r = str_replace('{id}', (string) ($row?->id ?? 'NULL'), $f['rules'] ?? 'nullable');
            if ($f['type'] === 'password') {
                $r = $row ? 'nullable|' . $r : 'required|' . $r;
            }
            $rules[$name] = $r;
        }
        $data = $request->validate($rules);

        foreach ($cfg['fields'] as $name => $f) {
            if ($f['type'] === 'checkbox') {
                $data[$name] = $request->boolean($name);
            }
        }
        if (array_key_exists('password', $data) && blank($data['password'])) {
            unset($data['password']);
        }
        if (isset($data['suggested_amounts'])) {
            $data['suggested_amounts'] = preg_replace('/\s+/', '', $data['suggested_amounts']);
        }

        return $data;
    }
}
