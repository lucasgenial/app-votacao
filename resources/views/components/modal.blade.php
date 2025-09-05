@switch($type)

    {{--EVENTO--}}
    @case("new-evento")
        @include("forms.modal.form-evento")
        @break
    @case("edit-evento")
        @include("forms.modal.form-edit-evento")
        @break

    {{--ACERVO--}}
    @case("view-acervo")
        @include("forms.modal.modal-view-acervo")
        @break

    {{--RELATORIO--}}
    @case("new-relatorio")
        @include('forms.modal.form-relatorio')
        @break

    {{--USUARIO--}}
    @case("new-usuario")
        @include("forms.modal.form-usuario")
        @break
    @case("edit-usuario")
        @include("forms.modal.form-edit-usuario")
        @break


    {{--ESCOLA--}}
    @case("new-escola")
        @include("forms.modal.form-escola")
        @break
    @case("edit-escola")
        @include("forms.modal.form-edit-escola")
        @break
@endswitch
