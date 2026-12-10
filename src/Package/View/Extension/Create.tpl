{{$response = Package.Raxon.Server:Extension:create(flags(), options())}}
{{$response|>object:'json'}}

