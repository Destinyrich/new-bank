{{-- Shared rejection dialog. Parent must provide x-data with `rej` (form action URL). --}}
<dialog class="modal" x-ref="dlg">
    <form method="POST" :action="rej">@csrf
        <div class="m-h"><h3>{{ $title ?? 'Reject' }}</h3><button class="x" type="button" @click="$refs.dlg.close()" aria-label="Close">×</button></div>
        <div class="m-b"><p class="muted small">{{ $hint ?? 'The customer will see this reason.' }}</p>
            <div class="field"><label for="rej-fb">Reason</label><textarea class="textarea" id="rej-fb" name="feedback" required maxlength="1000"></textarea></div></div>
        <div class="m-f"><button class="btn btn-ghost" type="button" @click="$refs.dlg.close()">Cancel</button><button class="btn btn-danger" type="submit">Reject</button></div>
    </form>
</dialog>
