 async function printResume(resume, jobTitle, description){

	let message = `You are an expert in resume analysis.
      Please analyze and rate this ${resume} with respect to the job title and suggest how to improve it.
      Your analysis should be solely based on the job title, and job description if provided, and nothing else.
      The rating can be low if the resume is bad. Be thorough and detailed.
      If there is a lot to improve, don't hesitate to give low scores. This is to help the user to improve their resume.
      The job title is: ${jobTitle}
      The job description is: ${description} 
      Return the analysis as an JSON object, without any other text and without the backticks.
      Do not include any other text or comments.`

      const feedback = await puter.ai.chat(
            [
                {
                    role: "user",
                    content: [
                        {
                            type: "text",
                            text: message,
                        },
                    ],
                },
            ],
            { model: "anthropic/claude-3.7-sonnet:thinking" }
        );

      if (!feedback){
         alert('Error: Failed to analyze resume');
         return
      }
    const feedbackText = typeof feedback.message.content === 'string'
            ? feedback.message.content
            : feedback.message.content[0].text;

    const data = JSON.parse(feedbackText);
    document.getElementById('resume-overview').innerHTML = 'Analysis Complete';
    Object.keys(data).forEach(key => displayResume(data, key));

 }


 function displayResume(data, key){

  	if(typeof data[key] === 'object' && data[key] !== null && !Array.isArray(data[key])){
	    const title = document.createElement('h5');
	    title.textContent = key;
	    document.getElementById('resume-overview').append(title);
	    Object.keys(data[key]).forEach(subkey =>displayResume(data[key], subkey));
	  }else{
	  	const title = document.createElement('h5');
	    title.textContent = key;
	    const content = document.createElement('div');
	    content.textContent = data[key];
	    document.getElementById('resume-overview').append(title, content);
	 }
 }