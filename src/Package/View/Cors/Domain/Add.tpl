{{$response = Package.Raxon.Server:Cors:domain.add(flags(), options())}}
{{$response|>object:'json'}}

