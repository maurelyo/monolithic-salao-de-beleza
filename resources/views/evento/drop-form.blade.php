<form id="evento-drop-form" class="col s12" method="POST"
      action="">
    @csrf
    @method('PUT')
    <input type="hidden" id="id_profissional" name="id_profissional" value="">
    <input type="hidden" id="dt_agenda" name="dt_agenda" value="">
    <input type="hidden" id="hr_inicial" name="hr_inicial" value="">
    <input type="hidden" id="hr_final" name="hr_final" value="">
</form>